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
            throw new FileException('File must have the MIME type .png');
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
}
