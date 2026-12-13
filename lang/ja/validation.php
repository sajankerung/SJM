
<?php

return [

    'required' => ':attributeは必須項目です。',
    'string' => ':attributeは文字列で入力してください。',
    'email' => '有効なメールアドレスを入力してください。',
    'unique' => 'この:attributeは既に使用されています。',
    'min' => [
        'numeric' => ':attributeは:min以上で入力してください。',
        'file' => ':attributeは:min KB以上である必要があります。',
        'string' => ':attributeは:min文字以上で入力してください。',
        'array' => ':attributeは:min個以上選択してください。',
    ],
    'max' => [
        'numeric' => ':attributeは:max以下で入力してください。',
        'file' => ':attributeは:max KB以下である必要があります。',
        'string' => ':attributeは:max文字以内で入力してください。',
        'array' => ':attributeは:max個以下にしてください。',
    ],
    'confirmed' => ':attributeが確認用の入力と一致しません。',
    'boolean' => ':attributeの値が正しくありません。',
    'date' => '有効な日付を入力してください。',
    'date_format' => ':attributeの形式が正しくありません。',
    'numeric' => ':attributeは数値で入力してください。',
    'integer' => ':attributeは整数で入力してください。',
    'in' => '選択された:attributeは無効です。',
    'exists' => '選択された:attributeは無効です。',
    'after' => ':attributeには:dateより後の日付を指定してください。',
    'before' => ':attributeには:dateより前の日付を指定してください。',
    'required_if' => ':otherが:valueの場合、:attributeは必須です。',
    'same' => ':attributeと:otherが一致しません。',
    'different' => ':attributeと:otherは異なる値にしてください。',
    'url' => '有効なURLを入力してください。',
    'regex' => ':attributeの形式が正しくありません。',

    'attributes' => [
        'name' => '氏名',
        'email' => 'メールアドレス',
        'password' => 'パスワード',
        'password_confirmation' => 'パスワード（確認）',
        'work_date' => '勤務日',
        'start_time' => '開始時間',
        'end_time' => '終了時間',
        'hourly_wage' => '時給',
        'title' => 'タスク名',
        'description' => '説明',
        'deadline' => '期限',
        'status' => 'ステータス',
    ],

];
