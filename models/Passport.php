<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "passport".
 *
 * @property int $id
 * @property int $user_id
 * @property int $passport_type_id
 * @property string|null $passport_another
 * @property string $passport_expire
 * @property string $passport_number
 *
 * @property DocType $passportType
 * @property User $user
 */
class Passport extends \yii\db\ActiveRecord
{
    public const SCENARIO = 'pasport';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'passport';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['passport_type_id', 'passport_expire', 'passport_number'], 'required'],
            [['passport_expire'], 'safe'],
            [['passport_another', 'passport_number'], 'string', 'max' => 255],
            [['passport_type_id'], 'exist', 'skipOnError' => true, 'targetClass' => DocType::class, 'targetAttribute' => ['passport_type_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
            ['passport_expire', 'date', 'format' => "php:Y-m-d"],
            [
                'passport_expire',
                'compare',
                'compareValue' => date("Y-m-d"),
                'operator' => ">=",
                'message' => 'Дата должна быть не раньше текущей даты.'
            ],
            [
                'passport_expire',
                'compare',
                "on" => $this->SCENARIO,
                'compareValue' => date("Y-m-d", strtotime("+180 days")),
                'operator' => ">=",
                'message' => 'Дата должна быть не менее 180 дней от текущей даты',
                'when' => function($model) {
                    return $model->passport_type_id != 1;
                },
                'whenClient' => "(attribute, value) => $('#passport-passport_type_id').val() != 1 && $('#passport-passport_type_id').val() != ''"
            ],
            [
                'passport_expire',
                'compare',
                'compareValue' => date("Y-m-d", strtotime("+190 days")),
                'operator' => ">=",
                'message' => 'Дата должна быть не менее 190 дней от текущей даты',
                'when' => function($model) {
                    return $model->passport_type_id != 1;
                },
                'whenClient' => "(attribute, value) => $('#passport-passport_type_id').val() != 1 && $('#passport-passport_type_id').val() != ''"
            ],
        ];


    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'User ID',
            'passport_type_id' => 'Выберите тип документа',
            'passport_another' => 'Напишите название документа',
            'passport_expire' => 'Действует до',
            'passport_number' => 'Номер документа',
        ];
    }

    /**
     * Gets query for [[PassportType]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPassportType()
    {
        return $this->hasOne(DocType::class, ['id' => 'passport_type_id']);
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }
}
