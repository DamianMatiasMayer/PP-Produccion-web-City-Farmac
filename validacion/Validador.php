<?php

class Validador
{
    public static function requerido(string $valor, string $mensaje): string
    {
        return $valor === '' ? $mensaje : '';
    }

    public static function largoMinimo(string $valor, int $minimo, string $mensaje): string
    {
        return mb_strlen($valor) < $minimo ? $mensaje : '';
    }

    public static function largoMaximo(string $valor, int $maximo, string $mensaje): string
    {
        return mb_strlen($valor) > $maximo ? $mensaje : '';
    }

    public static function email(string $valor, string $mensaje): string
    {
        return filter_var($valor, FILTER_VALIDATE_EMAIL) === false ? $mensaje : '';
    }

    public static function coincide(string $valor, string $otro, string $mensaje): string
    {
        return $valor !== $otro ? $mensaje : '';
    }
}