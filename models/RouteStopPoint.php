<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "route_stop_point".
 *
 * @property int $id
 * @property string $time_in
 * @property string $time_out
 * @property int $time_stop
 * @property int $direction_id
 * @property int $region_id
 * @property int $timestamp_id
 * @property int $stop_point_id
 *
 * @property Direction $direction
 * @property Region $region
 * @property StopPoint $stopPoint
 * @property Timestamp $timestamp
 */
class RouteStopPoint extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'route_stop_point';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['direction_id', 'region_id', 'timestamp_id', 'stop_point_id'], 'required'],
            [['time_in', 'time_out'], 'safe'],
            [['time_stop', 'direction_id', 'region_id', 'timestamp_id', 'stop_point_id'], 'integer'],
            [['timestamp_id'], 'exist', 'skipOnError' => true, 'targetClass' => Timestamp::class, 'targetAttribute' => ['timestamp_id' => 'id']],
            [['stop_point_id'], 'exist', 'skipOnError' => true, 'targetClass' => StopPoint::class, 'targetAttribute' => ['stop_point_id' => 'id']],
            [['direction_id'], 'exist', 'skipOnError' => true, 'targetClass' => Direction::class, 'targetAttribute' => ['direction_id' => 'id']],
            [['region_id'], 'exist', 'skipOnError' => true, 'targetClass' => Region::class, 'targetAttribute' => ['region_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'time_in' => 'Time In',
            'time_out' => 'Time Out',
            'time_stop' => 'Time Stop',
            'direction_id' => 'Direction ID',
            'region_id' => 'Region ID',
            'timestamp_id' => 'Timestamp ID',
            'stop_point_id' => 'Stop Point ID',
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
     * Gets query for [[Region]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRegion()
    {
        return $this->hasOne(Region::class, ['id' => 'region_id']);
    }

    /**
     * Gets query for [[StopPoint]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStopPoint()
    {
        return $this->hasOne(StopPoint::class, ['id' => 'stop_point_id']);
    }

    /**
     * Gets query for [[Timestamp]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTimestamp()
    {
        return $this->hasOne(Timestamp::class, ['id' => 'timestamp_id']);
    }
}
