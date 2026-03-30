<?php

declare(strict_types=1);

namespace app\controllers;

use app\dto\SumEventRequest;
use app\forms\SumEventForm;
use app\interfaces\EvenSumCalculatorInterface;
use yii\rest\Controller;
use yii\web\Response;

final class SumEventController extends Controller
{
    public function __construct(
        string $id,
        \yii\base\Module $module,
        private readonly EvenSumCalculatorInterface $calculator,
        array $config = [],
    ) {
        parent::__construct($id, $module, $config);
    }

    public function behaviors(): array
    {
        $behaviors = parent::behaviors();
        $behaviors['contentNegotiator']['formats']['application/json'] = Response::FORMAT_JSON;
        return $behaviors;
    }

    /**
     * POST /api/sum-event
     */
    public function actionCreate(): array|\yii\web\Response
    {
        $form = new SumEventForm();
        $form->load(\Yii::$app->request->getBodyParams(), '');

        if (!$form->validate()) {
            \Yii::$app->response->statusCode = 422;
            return ['errors' => $form->errors];
        }

        $dto = new SumEventRequest(numbers: array_map('intval', $form->numbers));
        $sum = $this->calculator->calculate($dto);

        return ['sum' => $sum];
    }
}
