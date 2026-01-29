<?php
/**
 * セクション1 テスト 1-11：厳密比較で値を除く（順序保持・再採番）
 *
 * やること
 *  - 関数 arrayWithout(array $src, array $remove): array を作る
 *  - $remove に含まれる値と 厳密比較（===）で一致 する要素を $src から すべて削除
 *  - 元の順序は保ち、返す配列は 0,1,2… に詰め直す（再採番）
 *
 * テスト例
 *  $result = arrayWithout([10, "10", 20, 10, 30], [10]);
 *  print_r($result);
 *  期待:
 *   Array
 *   (
 *       [0] => 10
 *       [1] => 20
 *       [2] => 30
 *   )
 *    ※ 文字列 "10" は残る（=== 判定のため）
 *
 * 実行方法
 *  - php 1-11.php
 */
// ここから実装してください
function arrayWithout(array $src, array $remove): array {
    $result = [];

    for ($i = 0; $i < count($src); $i++) {
        $keep = true;

        for ($j = 0; $j < count($remove); $j++) {
            if ($src[$i] === $remove[$j]) {
                $keep = false;
                break;
            }
        }

        if ($keep) {
            $result[] = $src[$i];
        }
    }

    return $result; 
}

$result = arrayWithout(
    [10, "10", 20, 10, 30], 
    [10]
);
print_r($result);
?> 