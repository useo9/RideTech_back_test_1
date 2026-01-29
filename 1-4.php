<?php
/**
 * セクション1 テスト 1-4：連想配列を「キー: 値」で出力
 *
 * やること
 *  1) $user = ['name'=>'Taro','age'=>20,'email'=>'taro@example.com']
 *  2) foreach で各項目を 1 行に 1 つ「キー: 値」の形で表示（順不同OK）
 *
 * 実行方法
 *  - php 1-4.php
 */
// ここから実装してください
$user = [
    'name'=>'Taro',
    'age'=>20,
    'email'=>'taro@example.com'];

foreach($user as $key=> $value){
    echo $key . ": ". $value . "\n";
}
?>  