<?php
use Carbon_Fields\Container;
use Carbon_Fields\Field;


function register_clients_tab(){
    Container::make('theme_options', 'Доп поля')
        ->add_tab('Наши клиенты', array(
            Field::make('complex', 'lw_clients_list', 'Список клиентов')
                ->set_layout('tabbed-horizontal')
                ->add_fields([
                    Field::make('text', 'name', 'Название компании')
                        ->set_required(true),
                    Field::make('text', 'link', 'Ссылка на сайт'),
                    Field::make('image', 'logo', 'Логотип'),
                    Field::make('text', 'alt_text', 'Альт для картинки'),
                ]),
        ))
        ->add_tab('Слайдер результаты', array(
            Field::make('complex', 'lw-rezultaty', 'Результаты')
                ->set_layout('tabbed-horizontal')
                ->add_fields(array(
                    Field::make('text', 'name', 'Название компании'),
                    Field::make('image', 'sshoot', 'График')
                        ->set_required(true),
                    Field::make('text', 'alt_text', 'Альт для графика'),
                    Field::make('text', 'under_paragraph', 'Параграф под скрином'),
                    Field::make('text', 'city', 'Основной город/страна продвижения'),
                    Field::make('text', 'trafik', 'На сколько поднялся трафик в процентах'),
                    Field::make('text', 'klyuchi', 'Количество ключей вошедших в топ-10'),
                    Field::make('text', 'koversiya', 'Во сколько раз увеличилась конверсия') 
                )),
        ))
        ->add_tab('Наши услуги', array(
            Field::make('complex', 'lw-uslugi', 'Услуги')
                ->set_layout('tabbed-horizontal')
                ->add_fields(array(
                    Field::make('text', 'name', 'Название услуги'),
                    Field::make('image', 'icon', 'Иконка'),
                    Field::make('text', 'subtitle', 'Подпись под названием'),
                    Field::make('textarea', 'description', 'Описание услуги')
                ))
        ))
        ->add_tab('Наши преимущества', array(
            Field::make('complex', 'lw-pluses', 'Преимущества')
                ->set_layout('tabbed-horizontal')
                ->add_fields(array(
                    Field::make('text', 'name', 'Название преимущества'),
                    Field::make('image', 'icon', 'Иконка'),
                    Field::make('textarea', 'description', 'Описание')
                ))
        ))
        ->add_tab('Значения компании', array(
            Field::make('complex', 'lw-values', 'Значение компании')
                ->set_layout('tabbed-horizontal')
                ->add_fields(array(
                    Field::make('text', 'name', 'Основное значение'),
                    Field::make('textarea', 'description', 'Описание')
                ))
        ))
        ->add_tab('Отзывы', array(
            Field::make('complex', 'lw-otzyvy', 'Отзывы о компании')
                ->set_layout('tabbed-horizontal')
                ->add_fields(array(
                    Field::make('text', 'name', 'Пользователь'),
                    Field::make('text', 'datetext', 'Дата'),
                    Field::make('text', 'dopclass', 'Класс слайда для цвета r, y или g'),
                    Field::make('image', 'avatar', 'Аватарка'),
                    Field::make('textarea', 'textotz', 'Сам отзыв'),
                ))
        ))
        ->add_tab('Прайс', array(
            Field::make('complex', 'lw-price', 'Прайс')
                ->set_layout('tabbed-horizontal')
                ->add_fields(array(
                    Field::make('text', 'name', 'Имя тарифа'),
                    Field::make('text', 'paragraph', 'мини-описание тарифа'),
                    Field::make('text', 'price', 'Цена'),
                    Field::make('textarea', 'description', 'Описание тарифа'),
                ))
        ))
        ->add_tab('Этапы', array(
            Field::make('complex', 'lw-stages', 'Этапы')
                ->set_layout('tabbed-horizontal')
                ->add_fields(array(
                    Field::make('image', 'icon', 'Иконка'),
                    Field::make('text', 'title', 'Название этапа'),
                    Field::make('text', 'description', 'Описание')
                ))
        ));
    }       

add_action('after_setup_theme', 'register_clients_tab');