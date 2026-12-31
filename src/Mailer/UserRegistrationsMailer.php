<?php
declare(strict_types=1);

namespace App\Mailer;

use App\Model\Entity\UserRegistration;
use Cake\Mailer\Mailer;

class UserRegistrationsMailer extends Mailer
{
    public function completed(UserRegistration $registration): void
    {
        $this
            ->setTo($registration->email)
            ->setSubject('ユーザー登録ありがとうございます')
            ->setEmailFormat('both')
            ->viewBuilder()
            ->setTemplate('user_registration_complete');

        $this->setViewVars([
            'registration' => $registration,
        ]);
    }
}
