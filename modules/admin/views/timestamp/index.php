<?php

use app\models\Direction;
use app\models\Timestamp;
use yii\bootstrap5\LinkPager;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\DetailView;
use yii\widgets\ListView;
use yii\widgets\Pjax;
/** @var yii\web\View $this */
/** @var app\modules\admin\models\TimestampSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Расписание рейсов';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="timestamp-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= Html::a("Добавить расписание", ['create'], ['class' => "btn btn-outline-success", 'data-method' => "post"]) ?>
    <?= Html::a("Добавить расписание", ['create2'], ['class' => "btn btn-outline-success", 'data-method' => "post"]) ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'pager' => [
            'class' => LinkPager::class,
        ],
        'columns' => [
            [
                "attribute" => 'direction_id',
                'format' => 'raw',
                'value' => fn($model) => $model->direction_id,
                'filter' => Direction::getDirection(),
            ],
            [
                "attribute" => 'data_start',
                'format' => 'raw',
                'value' => fn($model) => Yii::$app->formatter->asDatetime($model->date_start, "php:d.m.Y"),
                'filter' => false,
            ],
            [
                "attribute" => 'date_end',
                'format' => 'raw',
                'value' => fn($model) =>  Yii::$app->formatter->asDatetime($model->date_end, "php:d.m.Y"),
                'filter' => false,
            ],
            [
                "label" => 'Действие',
                'format' => 'html',
                'value' => fn($model) => Html::a("Просмотр", ['view', 'id' => $model->id], ['class' => "btn btn-outline-success"]),
                'filter' => false,
            ],

            
        ],
    ]) ?>

</div>
