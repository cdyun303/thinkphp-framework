<?php
/**
 * Vben
 * @author cdyun(121625706@qq.com)
 * @date 2026/10/24 23:41
 */

declare (strict_types=1);

namespace support\util;

class Vben
{
    /**
     * 字段映射配置：['字段名' => 是否放入 meta]
     * @var array|string[]
     */
    public static array $BASE_FIELDS = [
        'id' => false,
        'pid' => false,
        'redirect' => false,
        'children' => false,
        'type' => false,
        'name' => false,
        'path' => false,
        'status' => false,
        'component' => false,
        'auth_code' => false,
        'title' => true,
        'order' => true,
        'icon' => true,
        'active_icon' => true,
        'active_path' => true,
        'badge_type' => true,
        'badge' => true,
        'badge_variants' => true,
        'keep_alive' => true,
        'affix_tab' => true,
        'affix_tab_order' => true,
        'hide_in_menu' => true,
        'hide_children_in_menu' => true,
        'hide_in_breadcrumb' => true,
        'hide_in_tab' => true,
        'link' => true,
        'iframe_src' => true,
        'max_num_of_open_tab' => true,
        'no_basic_layout' => true,
        'open_in_new_window' => true,
        'query' => true,
    ];

    /**
     * 布尔字段列表
     * @var array|string[]
     */
    public static array $BOOLEAN_FIELDS = [
        'keep_alive',
        'affix_tab',
        'hide_in_menu',
        'hide_children_in_menu',
        'hide_in_breadcrumb',
        'hide_in_tab',
        'no_basic_layout',
        'open_in_new_window',
    ];

    /**
     * 节点转Vben格式
     * @param array $list
     * @return array
     */
    public static function toVbenNode(array $list): array
    {
        if (empty($list)) {
            return [];
        }

        $menu = [];
        foreach ($list as $key => $item) {
            if (!is_array($item)) {
                continue;
            }

            $menuItem = [
                'meta' => [],
            ];

            foreach ($item as $field => $value) {
                if (!isset(self::$BASE_FIELDS[$field])) {
                    continue; // 忽略未定义字段
                }

                // 布尔字段处理
                if (in_array($field, self::$BOOLEAN_FIELDS, true)) {
                    $value = ($value === 1 || $value === "1" || $value === true);
                }

                if (isset($item[$field]) && $item[$field] !== "") { // 忽略值不存在的字段
                    if (self::$BASE_FIELDS[$field]) {
                        $menuItem['meta'][$field] = $value;
                    } else {
                        $menuItem[$field] = $value;
                    }
                }
            }
            $menu[$key] = $menuItem;
        }
        return $menu;
    }


    /**
     * 转Vben菜单格式
     * @param array $list
     * @return array
     */
    public static function toVbenMenu(array $list): array
    {
        if (empty($list)) {
            return [];
        }

        $menu = [];
        foreach ($list as $key => $item) {
            if (!is_array($item)) {
                continue;
            }

            $baseFields = self::$BASE_FIELDS;
            unset($baseFields['type'], $baseFields['status']);

            $menuItem = [
                'meta' => [],
            ];

            foreach ($item as $field => $value) {
                if (!isset($baseFields[$field])) {
                    continue; // 忽略未定义字段
                }

                // 布尔字段处理
                if (in_array($field, self::$BOOLEAN_FIELDS, true)) {
                    $value = ($value === 1 || $value === "1" || $value === true);
                }

                if (isset($item[$field]) && $item[$field] !== "") { // 忽略值不存在的字段
                    if ($baseFields[$field]) {
                        if ($value) {
                            $menuItem['meta'][$field] = $value;
                        }
                    } else {
                        $menuItem[$field] = $value;
                    }
                }
            }
            $menu[$key] = $menuItem;
        }
        return $menu;
    }
}