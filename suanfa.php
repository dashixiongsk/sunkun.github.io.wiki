<?php
/**
 * Created by PhpStorm.
 * User: sunkun
 * Date: 2020-03-17
 * Time: 10:27
 */

//冒泡排序
function maopao($arr) {
    $count = count($arr);
    for ($i = 0; $i < $count; $i++) {
        for($j = 0; $j < $count-$i-1; $j++) {

            if ($arr[$i] > $arr[$j]) {

                $tmp = $arr[$j];
                $arr[$j] = $arr[$j+1];
                $arr[$j+1] = $tmp;

            }
        }
    }

    return $arr;

}


//快速排序

function quick_sort($arr) {

    if (!isset($arr[1])) {
        return $arr;
    }

    $mid = $arr[0];
    $left_arr = $right_arr = [];

    foreach ($arr as $v) {

        if ($v > $mid) {
            $right_arr[] = $v;
        }
        if ($v<$mid) {
            $left_arr[] = $v;
        }
    }

    $left_arr = quick_sort($left_arr);
    $left_arr[] = $mid;
    $right_arr = quick_sort($right_arr);

    return array_merge($left_arr, $right_arr);
}

//求整数x的平方根

function mysqort($x){
    if ($x == 0) {
        return 0;
    }
    $left = 1;
    $right = floor($x/2);
    while ($left < $right) {
        $mid = $right - floor(($right - $left)/2);
        if ($mid*$mid > $x) {
            $right = $mid -1;
        } else {
            $left = $mid;
        }
        echo 'mid:'.$mid . ' left:'.$left . ' right:'.$right ."<br/>";
    }

    return $left;
}

var_dump(mysqort(9));

/**
 * 力扣： https://leetcode-cn.com/problems/gu-piao-de-zui-da-li-run-lcof/
 * 假设把某股票的价格按照时间先后顺序存储在数组中，请问买卖该股票一次可能获得的最大利润是多少？
示例1：
输入: [7,1,5,3,6,4]
输出: 5
解释: 在第 2 天（股票价格 = 1）的时候买入，在第 5 天（股票价格 = 6）的时候卖出，最大利润 = 6-1 = 5 。
     注意利润不能是 7-1 = 6, 因为卖出价格需要大于买入价格。
示例 2:
输入: [7,6,4,3,1]
输出: 0
解释: 在这种情况下, 没有交易完成, 所以最大利润为 0。
 */
function myProfit($arr) {
    $len = count($arr);
    $min = $arr[0];
    $d_arr[0] = 0;
    for ($i = 1; $i< $len; $i++) {
        if ($arr[$i] < $min) {
            $min = $arr[$i];
            $d_arr[$i] = 0;
        } else {

            $d_arr[$i] = $arr[$i] - $min;
        }
    }
    return max($d_arr);
}

$arr = [7,1,5,3,6,4];
var_dump(myProfit($arr));
