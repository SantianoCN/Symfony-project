<?php

namespace App\Model;
use Symfony\Component\HttpFoundation\Request;

class User implements \JsonSerializable
{
    private ?int $id;
    private string $firstName;
    private string $middleName;
    private string $lastName;
    private string $birthday;
    private string $gender;
    private string $email;
    private string $phone;
    private string $avatar_path;

    public function __construct(
        ?int $id,
        string $firstName,
        string $middleName, 
        string $lastName,
        string $birthday,
        string $gender,
        string $email,
        string $phone,
        string $avatar_path
    ) {
        $this->id = $id;
        $this->firstName = $firstName;
        $this->middleName = $middleName;
        $this->lastName = $lastName;
        $this->birthday = $birthday;
        $this->gender = $gender;
        $this->email = $email;
        $this->phone = $phone;
        $this->avatar_path = $avatar_path;
    }
    
    public static function createFromRequest(Request $request): self
    {
        return new self(
            null, 
            $request->request->get('firstname'),
            $request->request->get('middlename'),
            $request->request->get('lastname'),
            $request->request->get('birthday'),
            $request->request->get('gender'),
            $request->request->get('email'),
            $request->request->get('phone'),
            $request->request->get('avatar')
        );    
    }

    public static function createFromArray(array $userData): self {
        return new self(
            null,
            $userData['firstname'],
            $userData['middlename'],
            $userData['lastname'],
            $userData['birthdate'],
            $userData['gender'],
            $userData['email'],
            $userData['phone'],
            $userData['avatar']
        );
    }

    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id,
            'firstName' => $this->firstName,
            'middleName' => $this->middleName,
            'lastName' => $this->lastName,
            'birthday' => $this->birthday,
            'gender' => $this->gender,
            'email' => $this->email,
            'phone' => $this->phone,
            'avatarPath' => $this->avatar_path
        ];
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFirstName(): string
    {
        return $this->firstName;
    }

    public function getMiddleName(): string
    {
        return $this->middleName;
    }

    public function getLastName(): string
    {
        return $this->lastName;
    }

    public function getBirthday(): string
    {
        return $this->birthday;
    }

    public function getGender(): string
    {
        return $this->gender;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getPhone(): string
    {
        return $this->phone;
    }

    public function getAvatarPath(): string
    {
        return $this->avatar_path;
    }
}