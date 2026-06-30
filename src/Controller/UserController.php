<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response as HttpFoundationResponse;
use App\Entity\User;
use App\Repository\UserRepository;
use DateFormatter;
use DateTime;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\Filesystem\Exception\FileNotFoundException;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Service\AvatarService;
use InvalidArgumentException;

final class UserController extends AbstractController
{
    private UserRepository $userRepository;
    private AvatarService $avatarService;

    public function __construct(UserRepository $userRepository, 
        AvatarService $avatarService)
    {
        $this->userRepository = $userRepository;
        $this->avatarService = $avatarService;
    }

    #[Route('/', name: 'users', methods: ['GET'])]
    public function index() {
        $users = $this->userRepository->findAll();
        if (ob_get_level()) {
            ob_clean();
        } 
        ob_start();
        require __DIR__ . '/../View/users.php';
        $html = ob_get_clean();
        return new HttpFoundationResponse($html);
    }

    #[Route('/users', name: 'user_search', methods: ['GET'])]
    public function search(Request $request) {
        $firstName = $request->query->get('firstname');
        $users = $this->userRepository->findBy([
            'firstName' => $firstName
        ]);
        if (ob_get_level()) {
            ob_clean();
        } 
        ob_start();
        require __DIR__ . '/../View/users.php';
        $html = ob_get_clean();
        return new HttpFoundationResponse($html);
    }

    #[Route('/signup', name: 'user_signup', methods: ['GET'])]
    public function signup(): HttpFoundationResponse {
        if (ob_get_level()) {
            ob_clean();
        }
        ob_start();
        require __DIR__ . '/../View/signup.php';
        $html = ob_get_clean();
        return new HttpFoundationResponse($html);
    }

    #[Route('/profile/{id}', name: 'user_profile', methods: ['GET'])]
    public function profile(int $id): HttpFoundationResponse {
        $user = $this->userRepository->find($id);
        if (ob_get_level()) {
            ob_clean();
        }   
        ob_start(); 
        require __DIR__ . '/../View/profile.php';
        $html = ob_get_clean();
    
        return new HttpFoundationResponse($html);
    }

    #[Route('/register', name: 'user_register', methods: ['POST'])]
    public function register(Request $request): RedirectResponse {
        $file = $request->files->get('avatar');
        if (!$file || !$file->isValid()) {
            throw new FileNotFoundException('File is required');
        }

        $formatDate = DateFormatter::isValidDateStr($request->request->get('birthday'));
        if (!$formatDate) {
            $this->addFlash('error', 'Unavailable birthday date format');
            return $this->redirect('user_signup');
        }
        
        $user = new User();
        $user->setFirstName($request->request->get('firstname'));
        $user->setMiddleName($request->request->get('middlename'));
        $user->setLastName($request->request->get('lastname'));
        $user->setGender($request->request->get('gender'));
        $user->setEmail($request->request->get('email'));
        $user->setBirthDate($formatDate);
        $this->userRepository->save($user);

        try {
            $this->avatarService->upload($user, $file);
            $this->userRepository->save($user);
        } catch (InvalidArgumentException $ex) {
            $this->addFlash('error', $ex->getMessage());
            return $this->redirectToRoute('user_signup');
        }
        
        return $this->redirectToRoute('user_profile', ['id' => $user->getId()]);
    }

    #[Route('/profile/{id}/upload-avatar', name: 'upload_avatar', methods: ['POST', 'PUT'])]
    public function uploadAvatar(Request $request, int $id): JsonResponse {
        $file = $request->files->get('avatar');
        if (!$file || !$file->isValid()) {
            return new JsonResponse([
                'success' => false,
                'message' => 'Upload error: ' . $file->getErrorMessage()
            ], 400);
        }

        $user = $this->userRepository->find($id);
        if (!$user) {
            return new JsonResponse([
                'success' => false,
                'message' => 'User deleted successfully'
            ], 404);
        }
        
        try {
            $this->avatarService->replace($user, $file);
            $this->userRepository->save($user);
        } catch(InvalidArgumentException $ex) {
            return new JsonResponse([
                'success' => false,
                'message' => $ex->getMessage()
            ], 400);
        }

        return new JsonResponse([
            'success' => true,
            'message' => 'Avatar has been updated'
        ], 200);
    }

    #[Route('/profile/{id}/edit')]
    public function edit(Request $request, int $id): JsonResponse {
        $json = $request->getContent();
        $data = json_decode($json, true);
        
        if (!$data) {
            return new JsonResponse([
                'success' => false,
                'message' => 'Bad request'
            ], 400);
        }

        $formatDate = DateFormatter::isValidDateStr($data['birthday']);
        if (!$formatDate) {
            $this->addFlash('error', 'Unavailable birthday date format');
            return new JsonResponse([
                'success' => false,
                'message' => 'Unavailable birthday date format'
            ], 400);
        }

        $user = $this->userRepository->find($id);
        $user->setFirstName($data['firstname']);
        $user->setMiddleName($data['middlename']);
        $user->setLastName($data['lastname']);
        $user->setGender($data['gender']);
        $user->setEmail($data['email']);
        $user->setBirthDate($formatDate);
        $this->userRepository->save($user);
        
        return new JsonResponse([
            'success' => true, 
            'message' => 'User has been updated'
        ], 200);
    }

    #[Route('/profile/{id}/delete', name: 'user-delete', methods: ['DELETE', 'POST', 'GET'])]
    public function delete(int $id): JsonResponse
    {
        $user = $this->userRepository->find($id);
        if (!$user) {
            return new JsonResponse([
                'success' => false,
                'message' => 'User not found'
            ], 404);
        }
        $this->userRepository->delete($user);
        
        return new JsonResponse([
            'success' => true,
            'message' => 'User deleted successfully'
        ]);
    }
}
