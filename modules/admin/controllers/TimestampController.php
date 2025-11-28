<?php

namespace app\modules\admin\controllers;

use app\models\Direction;
use app\models\RouteStopPoint;
use app\models\RouteStopPoint0;
use app\models\Timestamp;
use app\modules\admin\models\TimestampSearch;
use DateTime;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\VarDumper;

/**
 * TimestampController implements the CRUD actions for Timestamp model.
 */
class TimestampController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'verbs' => [
                    'class' => VerbFilter::class,
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all Timestamp models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new TimestampSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Timestamp model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new Timestamp model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Timestamp();

        if ($this->request->isPost) {
            $last = Timestamp::find(["direction_id" => Direction::getDirectionId("mn")])
                ->limit(1)
                ->orderBy('id', SORT_DESC)
                ->all();
        }

        if ($last) {
            // если оно есть, то делаем next5 по datetime + 7 дней
            $next5 = new \DateTime($last[0]->date_start);
            $next5->modify("+7 days");
        } else {
            // расписание пустое, то тогда делаем также переменную next5, однако считаем ещё сколько дней будет до следующей пятницы
            $day_n = (int)date('N');
            $add = ($day_n < 6 ? 5 : 12) - $day_n;
            $next5 = new \DateTime();
            $next5->modify("+$add days");
        }

        $date_next5 = $next5->format("Y-m-d");
        $model = new Timestamp();
        $model->date_start = $date_next5 . " 23:59:00";
        $model->date_end = $next5->modify("1 days")->format("Y-m-d") . " 11:00:00";
        $model->direction_id = Direction::getDirectionId('mn');

        // if ($model->save()) {
        //     return;
        // }
        // var_dump($next5); die;
        $next5->modify("1 days");
        $date_next5 = $next5->format("Y-m-d");

        $model = new Timestamp();
        $model->date_start = $date_next5 . " 20:00:00";
        $model->date_end = $next5->modify("+1 days")->format("Y-m-d") . " 07:00:00";
        $model->direction_id = Direction::getDirectionId('ru');
        var_dump($model->date_start, $model->date_end);
        die;

        return $this->redirect('/admin');
    }

    public function actionCreate2()
    {
        if ($this->request->isPost) {

            $last = Timestamp::find()->where(['direction_id' => Direction::getDirectionId('mn')])
                ->orderBy(["id" => SORT_DESC])
                ->limit(1)
                ->all();
            if ($last) {
                $next5 = new \DateTime($last[0]->date_start);
                $next5->modify("+7days");
            } else {
                $day_n = (int)date("N");
                $add = ($day_n < 6 ? 5 : 12) - $day_n;
                $next5 = new \DateTime;
                $next5->modify("+$add days");
            }



            $day_next5 = $next5->format("Y-m-d");

            $model = new Timestamp();
            $model->date_start = $day_next5 . " 23:59";
            $model->date_end = $next5->modify("+1 days")->format("Y-m-d") . " 11:00";
            $model->direction_id = Direction::getDirectionId("mn");

            if ($model->save()) {
                $this->record_route_stop("mn", $model->id, $day_next5);
            }

            $model = new Timestamp();
            $model->date_start = $next5->modify("+1 days")->format("Y-m-d") . " 20:00";
            $model->date_end = $next5->modify("+1 days")->format("Y-m-d") . " 07:00";
            $model->direction_id = Direction::getDirectionId("ru");
            if ($model->save()) {
                $this->record_route_stop("ru", $model->id, $day_next5);
            }


            return $this->redirect("/admin");
        }
    }

    public function record_route_stop($direction, $id, $date_next5)
    {
        $route = RouteStopPoint0::find()->where(['direction_id' => Direction::getDirectionId($direction)])->asArray()->all();

        $date = new \DateTime();
        $time = null;

        foreach ($route as $way) {
            $route_stop_point = new RouteStopPoint();
            $route_stop_point->load($way, '');

            // VarDumper::dump(strtotime($route_stop_point->time_out), 10, true); die;

            if ($time && $route_stop_point->time_out) {
                if (strtotime($time) < strtotime($route_stop_point->time_out)) {
                    $date->modify("+1days");
                }
            }

            $time = $route_stop_point->time_out;

            if ($route_stop_point->time_out) {
                $route_stop_point->time_out = $date->format("Y-m-d") . " " . $route_stop_point->time_out;
            }
            if ($route_stop_point->time_in) {
                $route_stop_point->time_in = $date->format("Y-m-d") . " " . $route_stop_point->time_in;
            }
            $route_stop_point->timestamp_id = $id;

            if (!$route_stop_point->save()) {
                VarDumper::dump($route_stop_point->errors, 10, true); die;
            };
        }
    }


    /**
     * Updates an existing Timestamp model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Timestamp model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Timestamp model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Timestamp the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Timestamp::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
