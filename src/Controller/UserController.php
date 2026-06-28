<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use App\Services\DatabaseService as ServicesDatabaseService;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response as HttpFoundationResponse;
use App\Table\UserTable;
use App\Model\User;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use File;
use Symfony\Component\Filesystem\Exception\FileNotFoundException;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Flex\Response;

final class UserController extends AbstractController
{
    private UserTable $userTable;

    private const ALLOWED_TYPES = [
        'image/png' => '.png',
        'image/jpeg' => '.jpg',
        'image/gif' => '.gif'
    ];

    public function __construct(ServicesDatabaseService $databaseService)
    {
        $pdo = $databaseService->connectDatabase();
        $this->userTable = new UserTable($pdo);
    }

    #[Route('/', name: 'users', methods: ['GET'])]
    public function index() {
        $users = $this->userTable->getAll();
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
        $user = $this->userTable->find($id);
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
        if (!$file->isValid()) {
            throw new FileNotFoundException('Upload error: ' . $file->getErrorMessage());
        }

        $mime = $file->getMimeType();
        if ($mime === null || !isset(UserController::ALLOWED_TYPES[$mime])) {
            throw new FileException('File must have the MIME type .png/.jpeg/.gif');
        }

        $extension = UserController::ALLOWED_TYPES[$mime];
        $filePath = $file->getPathname();
        $uploadDir = __DIR__ . '/../../public/uploads/';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileName = 'avatar';
        $request->request->set('avatar', $fileName . $extension);
        $user = User::createFromRequest($request);
        $userId = $this->userTable->save($user);

        $fileContent = file_get_contents($filePath);
        file_put_contents($uploadDir . $fileName . $userId . $extension, $fileContent);
        
        return $this->redirectToRoute('user_profile', ['id' => $userId]);
    }

    public function findAvatarById(string $dir, int $id, string $filename) {
        foreach (UserController::ALLOWED_TYPES as $ext) {
            $filePath = $dir . $filename . $id . $ext;
            if (file_exists($filePath)) {
                return $filePath;
            } 
        }
        return null;
    }

    #[Route('/profile/{id}/upload-avatar', name: 'upload_avatar', methods: ['POST', 'PUT'])]
    public function uploadAvatar(Request $request, int $id): JsonResponse {
        $file = $request->files->get('avatar');
        if (!$file->isValid()) {
            throw new FileNotFoundException('Upload error: ' . $file->getErrorMessage());
        }

        $mime = $file->getMimeType();
        if ($mime === null || !isset(UserController::ALLOWED_TYPES[$mime])) {
            throw new FileException('File must have the MIME type .png/.jpeg/.gif');
        }
        
        $fileDir = __DIR__ . '/../../public/uploads/';
        $filePath = $this->findAvatarById($fileDir, $id, 'avatar');
        if ($filePath) {
            unlink($filePath);
        }

        $filePath = $file->getPathname();
        $content = file_get_contents($filePath);
        $filePath =  'avatar' . $id . UserController::ALLOWED_TYPES[$mime];
        $fullPath = $fileDir . $filePath;
        file_put_contents($fullPath, $content);

        $result = $this->userTable->updateAvatar($id, $filePath);

        return new JsonResponse([
            'success' => $result->success,
            'message' => $result->message
        ], $result->success ? 200 : ($result->serverError ? 500 : 404));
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
        $result = $this->userTable->update($id, $data);
        if ($result->success) {
            return new JsonResponse([
                'success' => true, 
                'message' => $result->message
            ], 200);
        } else {
            return new JsonResponse([
                'success' => false,
                'message' => $result->message 
            ], $result->serverError ? 500 : 404);
        }
    }

    #[Route('/profile/{id}/delete', name: 'user-delete', methods: ['DELETE', 'POST', 'GET'])]
    public function delete(int $id): JsonResponse
    {
        $isDeleted = $this->userTable->delete($id);
        if ($isDeleted) {
            return new JsonResponse([
                'success' => true,
                'message' => 'User deleted successfully'
            ]);
        }
        return new JsonResponse([
            'success' => false,
            'message' => 'User not found'
        ], 404);
    }
}
