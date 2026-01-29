<?php
/**
 * セクション1 テスト 1-14：行列を転置する（m×n → n×m）
 *
 * やること
 *  - 関数 transpose(array $matrix): array を作る
 *  - 空配列 または 各行の長さが不一致（長方形でない）なら 空配列 を返す
 *  - 正常時は m×n を n×m に転置
 *
 * テスト例
 *  $mat = [[1,2,3],[4,5,6]];
 *  print_r(transpose($mat));
 *  期待:
 *    Array
 *      ( 
 *        [0] => Array (
 *          [0] => 1
 *          [1] => 4
 *        )
 *        [1] => Array (
 *          [0] => 2
 *          [1] => 5
 *        )
 *        [2] => Array (
 *          [0] => 3
 *          [1] => 6
 *        )
 *      )
 *    )
  *
  *  テスト例: 空配列
  *  $mat = [];
  *  print_r(transpose($mat));
  *  期待:
  *    Array
  *      (
  *      )
  *
  *  テスト例: 各行の長さが不一致
  *  $mat = [[1,2,3],[4,5]];
  *  print_r(transpose($mat));
  *  期待:
  *    Array
  *      (
  *      )
 *
 * 実行方法
 *  - php 1-14.php
 */

// ここから実装してください
function transpose(array $matrix): array {
    if (empty($matrix)) return [];

    $rowLen = count($matrix[0]);
    foreach ($matrix as $row) {
        if (count($row) !== $rowLen) return [];
    }

    $transposed = [];
    for ($i = 0; $i < $rowLen; $i++) {
        $newRow = [];
        foreach ($matrix as $row) {
            $newRow[] = $row[$i];
        }
        $transposed[] = $newRow;
    }

    return $transposed;
}

$matrices = [
    [[1,2,3],[4,5,6]], 
    [],                
    [[1,2,3],[4,5]]  
];

foreach ($matrices as $mat) {
    $res = transpose($mat);
    if (!empty($res)) {  
        print_r($res);
    }
}
?>
