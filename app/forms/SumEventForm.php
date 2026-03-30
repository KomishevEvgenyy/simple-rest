<?php

declare(strict_types=1);

namespace app\forms;

use yii\base\Model;

/**
 * Validates the incoming JSON body for POST /api/sum-event.
 * Maps validated data into a DTO via toDto().
 */
final class SumEventForm extends Model
{
    public mixed $numbers = null;

    public function rules(): array
    {
        return [
            [['numbers'], 'required'],
            [['numbers'], 'each', 'rule' => ['integer']],
        ];
    }

    /**
     * 'each' requires the value to be an array; surface a clear message when it isn't.
     */
    public function beforeValidate(): bool
    {
        if (!is_array($this->numbers)) {
            $this->addError('numbers', 'numbers must be an array of integers.');
            return false;
        }

        return parent::beforeValidate();
    }
}
