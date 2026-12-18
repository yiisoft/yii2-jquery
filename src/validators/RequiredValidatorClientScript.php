<?php

declare(strict_types=1);

/**
 * @link https://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license https://www.yiiframework.com/license/
 */

namespace yii\jquery\validators;

use yii\base\BaseObject;
use yii\base\Model;
use yii\helpers\Json;
use yii\validators\client\ClientValidatorScriptInterface;
use yii\validators\RequiredValidator;
use yii\validators\ValidationAsset;
use yii\validators\Validator;
use yii\web\View;

/**
 * jQuery client-side script for {@see RequiredValidator}.
 *
 * @implements ClientValidatorScriptInterface<RequiredValidator>
 *
 * @author Wilmer Arambula <terabytesoftw@gmail.com>
 * @since 1.0
 */
class RequiredValidatorClientScript extends BaseObject implements ClientValidatorScriptInterface
{
    /**
     * @return array{message: string, messageParts?: non-empty-list<string>, requiredValue?: mixed, strict?: int}
     */
    public function getClientOptions(Validator $validator, Model $model, string $attribute): array
    {
        $label = $model->getAttributeLabel($attribute);
        $params = ['attribute' => $label];

        if ($validator->requiredValue !== null) {
            $params['requiredValue'] = $validator->requiredValue;
        }

        // Distinguish the message's {value} placeholders from literal text in the label or the required value.
        if (
            str_contains($label, '{value}')
            || (is_string($validator->requiredValue) && str_contains($validator->requiredValue, '{value}'))
        ) {
            $params['value'] = bin2hex(random_bytes(16));
        }

        $options = ['message' => $validator->getFormattedClientMessage($validator->message, $params)];

        if (isset($params['value'])) {
            $options['messageParts'] = explode($params['value'], $options['message']);
            $options['message'] = implode('{value}', $options['messageParts']);
        }

        if ($validator->requiredValue !== null) {
            $options['requiredValue'] = $validator->requiredValue;
        }

        if ($validator->strict) {
            $options['strict'] = 1;
        }

        return $options;
    }

    public function register(Validator $validator, Model $model, string $attribute, View $view): string
    {
        ValidationAsset::register($view);

        $options = $this->getClientOptions($validator, $model, $attribute);

        return 'yii.validation.required(value, messages, ' . Json::htmlEncode($options) . ');';
    }
}
