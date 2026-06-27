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

final class UserController extends AbstractController
{
    private UserTable $userTable;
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
        $user = User::createFromRequest($request);
        $userId = $this->userTable->save($user);
        return $this->redirectToRoute('user_profile', ['id' => $userId]);
    }
}
