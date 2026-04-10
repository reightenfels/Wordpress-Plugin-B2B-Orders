<?php
namespace CrazyB2BOrders\PluginBuilder\CPT;

class B2BOrderCPT
{
    /**
     * Создает CPT заявки B2B
     */
    public static function create(): void
    {
        add_action('init', function () {
            $labels = array(
                'name'                  => 'Заявки B2B',
                'singular_name'         => 'Заявка B2B',
                'menu_name'             => 'Заявки B2B',
                'name_admin_bar'        => 'Заявка B2B',
                'archives'              => 'Архив заявок B2B',
                'parent_item_colon'     => 'Родительская заявка',
                'all_items'             => 'Все заявки B2B',
                'add_new_item'          => 'Добавить новую заявку',
                'add_new'               => 'Добавить новую',
                'new_item'              => 'Новая заявка',
                'edit_item'             => 'Редактировать заявку',
                'update_item'           => 'Обновить заявку',
                'view_item'             => 'Посмотреть заявку',
                'view_items'            => 'Просмотр заявок',
                'search_items'          => 'Поиск заявок',
                'not_found'             => 'Не найдено',
                'not_found_in_trash'    => 'Не найдено в корзине',
            );

            $args = array(
                'label'                 => 'Заявка B2B',
                'description'           => 'Заявки B2B',
                'labels'                => $labels,
                'supports'              => array( 'title', 'editor', 'excerpt', 'author', 'thumbnail', 'comments', 'revisions', 'custom-fields' ),
                'taxonomies'            => array( ), 
                'hierarchical'          => false, // false = как посты, true = как страницы (с иерархией)
                'public'                => true,  // Доступен ли публично
                'show_ui'               => true,  // Показывать ли интерфейс в админке
                'show_in_menu'          => true,  // Показывать ли в меню админки
                'menu_position'         => 5,     // Позиция в меню (ниже "Записи")
                'menu_icon'             => 'dashicons-portfolio', // Иконка (см. Dashicons)
                'show_in_admin_bar'     => true,
                'show_in_nav_menus'     => true,
                'can_export'            => true,
                'delete_with_user'      => false,
                'exclude_from_search'   => false,
                'publicly_queryable'    => true,
                'capability_type'       => 'post',
                'show_in_rest'          => true, // Важно для работы редактора Gutenberg и REST API
                'rewrite'               => array('slug' => 'orders_b2b'), // URL адрес (site.com/projects/)
                'has_archive'           => true, // Есть ли страница архива
            );

            register_post_type( 'order_b2b', $args );
        });
    }
}
?>