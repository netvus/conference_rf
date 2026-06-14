<?php

function get_portal_name(): string
{
    return "Конференции.РФ";
}

function get_venue_types(): array
{
    return [
        "Аудитория",
        "Коворкинг",
        "Кинозал",
    ];
}

function get_payment_methods(): array
{
    return [
        "Карта",
        "Наличные",
        "Безналичный расчет",
    ];
}

function get_application_status_labels(): array
{
    return [
        "new" => "Новая",
        "assigned" => "Мероприятие назначено",
        "finished" => "Мероприятие завершено",
    ];
}

function get_application_status_badges(): array
{
    return [
        "new" => "text-bg-secondary",
        "assigned" => "text-bg-warning",
        "finished" => "text-bg-success",
    ];
}

function parse_application_date(string $date): ?string
{
    $date = trim($date);

    if($date === ""){
        return null;
    }

    $parsed = DateTime::createFromFormat("d.m.Y", $date);
    $errors = DateTime::getLastErrors();

    if(
        !$parsed ||
        $parsed->format("d.m.Y") !== $date ||
        ($errors !== false && ($errors["warning_count"] > 0 || $errors["error_count"] > 0))
    ){
        return null;
    }

    return $parsed->format("Y-m-d");
}

function format_application_date(?string $date): string
{
    if(!$date){
        return "";
    }

    $parsed = DateTime::createFromFormat("Y-m-d", $date);

    if(!$parsed){
        return $date;
    }

    return $parsed->format("d.m.Y");
}
