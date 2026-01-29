<?php
/**
 * セクション1 テスト 1-7：平均値を計算する関数（非数は無視）
 *
 * やること
 *  1) 関数 avgOf(array $xs): float を作る
 *     - 数値に変換できる要素のみ対象に平均を計算
 *     - 対象 0 件のときは 0.0 を返す
 *  2) テスト: [1, "2", "x", 3.0] を渡し、小数第 1 位まで表示（例: 2.0 など）
 *
 * 実行方法
 *  - php 1-7.php
 */
// ここから関数を定義してください
function avgOf(array $xs): float {
        $nums = array_filter($xs, 'is_numeric');
        return $nums ? array_sum($nums) / count($nums) : 0.0;
    }

// ここから表示処理を実装してください（テスト呼び出し）
$xs = [1,"2","x",3.0];
echo number_format(avgOf($xs), 1) . "\n";
?>  