<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "timestamp".
 *
 * @property int $id
 * @property string $date_start
 * @property string $date_end
 * @property int $direction_id
 * @property string $bus
 *
 * @property Direction $direction
 * @property RouteStopPoint[] $routeStopPoints
 */
class Timestamp extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'timestamp';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['date_start', 'date_end', 'direction_id'], 'required'],
            [['date_start', 'date_end', 'bus'], 'safe'],
            [['direction_id'], 'integer'],
            [['direction_id'], 'exist', 'skipOnError' => true, 'targetClass' => Direction::class, 'targetAttribute' => ['direction_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'date_start' => 'Дата старта',
            'date_end' => 'Дата конца',
            'direction_id' => 'Направление',
            'bus' => 'Bus',
        ];
    }

    /**
     * Gets query for [[Direction]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDirection()
    {
        return $this->hasOne(Direction::class, ['id' => 'direction_id']);
    }

    /**
     * Gets query for [[RouteStopPoints]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRouteStopPoints()
    {
        return $this->hasMany(RouteStopPoint::class, ['timestamp_id' => 'id']);
    }
}
