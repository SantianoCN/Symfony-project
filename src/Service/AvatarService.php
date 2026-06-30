<?php

namespace App\Service;

use App\Entity\User;
use InvalidArgumentException;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class AvatarService {

    public const ALLOWED_TYPES = [
        'image/png' => '.png',
        'image/jpeg' => '.jpg',
        'image/gif' => '.gif'
    ];

    private const FILE_NAME = 'avatar';

    public function __construct(
        #[Autowire('%kernel.project_dir%/public/uploads/')]
        private readonly string $uploadDir) {
    }

    public function upload(User $user, UploadedFile $file) {
        $mime = $file->getMimeType();
        if ($mime === null || !isset(AvatarService::ALLOWED_TYPES[$mime])) {
            throw new InvalidArgumentException('File must have the MIME type .png/.jpeg/.gif');
        }

        $ext = AvatarService::ALLOWED_TYPES[$file->getMimeType()];
        $fileContent = file_get_contents($file);

        if (!is_dir($this->uploadDir)) {
            mkdir($this->uploadDir, 0777, true);
        }

        file_put_contents($this->uploadDir . AvatarService::FILE_NAME . $user->getId() . $ext, $fileContent);
        $user->setAvatarPath(self::FILE_NAME . $user->getId() . $ext);
    }

    public function replace(User $user, UploadedFile $file) {
        $filePath = $this->findByUserId($this->uploadDir, $user->getId(), 'avatar');
        if ($filePath) {
            unlink($filePath);
        }

        $this->upload($user, $file);
    }

    private function findByUserId(string $dir, int $id, string $filename) {
        foreach (AvatarService::ALLOWED_TYPES as $ext) {
            $filePath = $dir . $filename . $id . $ext;
            if (file_exists($filePath)) {
                return $filePath;
            } 
        }
        return null;
    }
}