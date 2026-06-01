<?php

namespace App\Controller\User;

use App\Entity\Certification;
use App\Entity\Examen;
use App\Enum\TypeExamenEnum;
use App\Repository\ExamenRepository;
use App\Repository\PaymentRepository;
use App\Repository\QuestionRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/user/exam')]
#[IsGranted('ROLE_USER')]
class ExamController extends AbstractController
{
    #[Route('/start/{id}/{type}', name: 'exam_start')]
    public function start(
        Certification $certification,
        string $type,
        QuestionRepository $questionRepository,
        PaymentRepository $paymentRepository,
        EntityManagerInterface $entityManager,
        Request $request
    ): Response {
        $typeExamen = TypeExamenEnum::tryFrom(strtoupper($type));

        if (!$typeExamen) {
            throw $this->createNotFoundException('Type d examen invalide');
        }

        if (!$typeExamen->estGratuit()) {
            $hasPaid = $paymentRepository->hasSuccessfulPaymentForCertification($this->getUser(), $certification);
            if (!$hasPaid) {
                $this->addFlash('warning', 'L examen complet necessite un paiement valide.');
                return $this->redirectToRoute('certification_show', ['slug' => $certification->getSlug()]);
            }
        }

        $nbQuestions = $typeExamen === TypeExamenEnum::BLANC ? (int) $request->query->get('count', 20) : 50;
        if ($typeExamen === TypeExamenEnum::BLANC && !in_array($nbQuestions, [10, 20, 30], true)) {
            $nbQuestions = 20;
        }

        $questions = $questionRepository->findRandomByCertification($certification, $nbQuestions);
        if (count($questions) < $nbQuestions) {
            $this->addFlash('error', 'Pas assez de questions disponibles pour cette certification.');
            return $this->redirectToRoute('certification_show', ['slug' => $certification->getSlug()]);
        }

        $examen = new Examen();
        $examen->setUser($this->getUser());
        $examen->setCertification($certification);
        $examen->setType($typeExamen);

        $questionsData = array_map(static function ($q) {
            return [
                'id' => $q->getId(),
                'question' => $q->getQuestion(),
                'type' => $q->getType()->value,
                'options' => $q->getOptions(),
            ];
        }, $questions);

        $examen->setQuestions($questionsData);
        $examen->setDureeTotaleMinutes($nbQuestions * 2);
        $examen->setIpAddress($request->getClientIp());
        $examen->setUserAgent($request->headers->get('User-Agent'));

        $entityManager->persist($examen);
        $entityManager->flush();

        return $this->redirectToRoute('exam_take', ['id' => $examen->getId()]);
    }

    #[Route('/take/{id}', name: 'exam_take')]
    public function take(Examen $examen): Response
    {
        if ($examen->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        if ($examen->isTermine()) {
            return $this->redirectToRoute('exam_result', ['id' => $examen->getId()]);
        }

        return $this->render('exam/take.html.twig', [
            'examen' => $examen,
        ]);
    }

    #[Route('/submit/{id}', name: 'exam_submit', methods: ['POST'])]
    public function submit(
        Examen $examen,
        Request $request,
        QuestionRepository $questionRepository,
        EntityManagerInterface $entityManager
    ): Response {
        if ($examen->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        $reponses = $request->request->all('reponses');
        $score = 0;
        $totalQuestions = count($examen->getQuestions());

        foreach ($examen->getQuestions() as $questionData) {
            $questionId = $questionData['id'];
            $question = $questionRepository->find($questionId);

            if ($question && isset($reponses[$questionId])) {
                $reponseUtilisateur = $reponses[$questionId];
                if ($question->isReponseCorrecte($reponseUtilisateur)) {
                    $score++;
                }
            }
        }

        $scorePercent = $totalQuestions > 0 ? ($score / $totalQuestions) * 100 : 0;

        $examen->setScore($scorePercent);
        $examen->setTermine(true);
        $entityManager->flush();

        return $this->redirectToRoute('exam_result', ['id' => $examen->getId()]);
    }

    #[Route('/result/{id}', name: 'exam_result')]
    public function result(Examen $examen): Response
    {
        if ($examen->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        if (!$examen->isTermine()) {
            return $this->redirectToRoute('exam_take', ['id' => $examen->getId()]);
        }

        return $this->render('exam/result.html.twig', [
            'examen' => $examen,
        ]);
    }

    #[Route('/history', name: 'exam_history')]
    public function history(ExamenRepository $examenRepository): Response
    {
        $examens = $examenRepository->findBy(
            ['user' => $this->getUser()],
            ['createdAt' => 'DESC']
        );

        return $this->render('exam/history.html.twig', [
            'examens' => $examens,
        ]);
    }
}
