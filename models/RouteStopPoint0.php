<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "route_stop_point_0".
 *
 * @property int $id
 * @property string $time_in
 * @property string $time_out
 * @property int $time_stop
 * @property int $direction_id
 * @property int $region_id
 * @property int $stop_point_id
 *
 * @property Direction $direction
 * @property Region $region
 * @property StopPoint $stopPoint
 */
class RouteStopPoint0 extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'route_stop_point_0';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['time_in', 'time_out', 'time_stop', 'direction_id', 'region_id', 'stop_point_id'], 'required'],
            [['time_in', 'time_out'], 'safe'],
            [['time_stop', 'direction_id', 'region_id', 'stop_point_id'], 'integer'],
            [['stop_point_id'], 'exist', 'skipOnError' => true, 'targetClass' => StopPoint::class, 'targetAttribute' => ['stop_point_id' => 'id']],
            [['region_id'], 'exist', 'skipOnError' => true, 'targetClass' => Region::class, 'targetAttribute' => ['region_id' => 'id']],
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
            'time_in' => 'Time In',
            'time_out' => 'Time Out',
            'time_stop' => 'Time Stop',
            'direction_id' => 'Direction ID',
            'region_id' => 'Region ID',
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
}
