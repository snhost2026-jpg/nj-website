<?php

namespace app\models;

use yii\base\Model;

/**
 * Admin password change form for Studio CMS.
 */
class ChangePasswordForm extends Model
{
    public string $current_password = '';
    public string $new_password = '';
    public string $confirm_password = '';

    private User $_user;

    public function __construct(User $user, array $config = [])
    {
        $this->_user = $user;
        parent::__construct($config);
    }

    public function rules(): array
    {
        return [
            [['current_password', 'new_password', 'confirm_password'], 'required'],
            ['current_password', 'validateCurrentPassword'],
            ['new_password', 'string', 'min' => 8, 'max' => 128],
            ['confirm_password', 'compare', 'compareAttribute' => 'new_password', 'message' => 'Passwords do not match.'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'current_password' => 'Current Password',
            'new_password' => 'New Password',
            'confirm_password' => 'Confirm New Password',
        ];
    }

    public function validateCurrentPassword(string $attribute): void
    {
        if (!$this->hasErrors() && !$this->_user->validatePassword($this->current_password)) {
            $this->addError($attribute, 'Current password is incorrect.');
        }
    }

    public function changePassword(): bool
    {
        if (!$this->validate()) {
            return false;
        }
        $this->_user->setPassword($this->new_password);
        $this->_user->generateAuthKey();
        return $this->_user->save(false);
    }
}
