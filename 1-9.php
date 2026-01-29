<?php
/**
 * セクション1 テスト 1-9：20 歳以上の名前だけを返す関数
 *
 * やること
 *  1) 関数 filterAdults(array $users): string を作る
 *     - $users は ['name'=>string,'age'=>int] の配列
 *     - 年齢が 20 以上の人の name だけを取り出し、カンマ区切りの文字列で返す
 *  2) テストデータで呼び出して結果を表示
 *     - $data = [['name'=>'Taro','age'=>19],['name'=>'Mika','age'=>22],['name'=>'Ken','age'=>20]];
 *     - 期待: "Mika,Ken"
 *
 * 実行方法
 *  - php 1-9.php
 */
// ここから関数を定義してください
function filterAdults(array $users): string {
    $names = [];

    foreach ($users as $user) {
        if ($user['age'] >= 20) {
            $names[] = $user['name'];  
        }
    }

    return implode(",", $names); 
}

// ここから表示処理を実装してください（テスト呼び出し）
$date = [
    ['name'=> 'Taro','age'=>19],
    ['name'=>'Mika','age'=>22],
    ['name'=>'Ken','age'=>20]
];

echo filterAdults($date) . "\n";
?>  