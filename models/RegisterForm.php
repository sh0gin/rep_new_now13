<?php

namespace app\models;

use Yii;
use yii\base\Model;

class RegisterForm extends Model
{
    public int $id = 0;
    public string $name = "";
    public string $surname = "";
    public string $patronymic = "";
    public string $email = "";
    public string $phone = "";
    public string $password = "";
    public string $password_repeat = "";
    public string $rules = "";




    /**
     * @return array the validation rules.
     */
    public function rules()
    {
        return [
            [['name', 'surname', 'patronymic', 'email', 'phone', 'password'], 'required'],
            [['name', 'surname', 'patronymic', 'email', 'phone', 'password'], 'string', 'max' => 255],
            ['email', 'unique', 'targetClass' => User::class, 'targetAttribute' => "email"],
            ['email', 'email'],
            [['name', 'surname', 'patronymic'], 'match', 'pattern' => "/^[а-яa-zё\-]+$/ui", 'message' => "Обязательное поле кириллические или латинские буквы и тире"],
            ['password', 'match', 'pattern' => "/^[a-z\d]+$/i", 'message' => "Пароль должен быть  из латинских букв и цифр"],
            ['password', 'string', 'min' => 6, 'max' => 20],
            ['phone', 'match', 'pattern' => '/^\+\d{11}$/', 'message' => "Телефон должен быть в формате +99999999999"],
            ['rules', 'required', 'requiredValue' => 1, 'message' => "Необходимо дать согласие на обработку персональных данных"],
            ['password_repeat', 'compare', 'compareAttribute' => 'password'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Имя',
            'surname' => 'Фамилия',
            'patronymic' => 'Отчество',
            'email' => 'Почта',
            'phone' => 'Телефон',
            'password' => 'Пароль',
            'password_repeat' => 'Повтор пароля',
            'rules' => 'Согласие на обработку персональных данных.',
        ];
    }
}
