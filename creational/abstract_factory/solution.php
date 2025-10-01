<?php

declare(strict_types=1);


interface FactoryInterface
{
    public function button();

    public function input();

    public function textarea();
}

class WinFactory implements FactoryInterface
{
    public function button(): ButtonWin
    {

    }

    public function input(): InputWin
    {

    }

    public function textArea(): TextAreaWin
    {

    }
}

class IOSFactory
{
    public function button(): ButtonIOS
    {

    }

    public function input(): InputIOS
    {

    }

    public function textArea(): TextAreaIOS
    {

    }
}

class ButtonIOS
{
}

class ButtonWin
{
}

class InputIOS
{
}

class InputWin
{
}

class TextAreaIOS
{
}

class TextAreaWin
{
}

class FactorySelector
{
    public static function select(): FactoryInterface
    {
        $factories = [
            'win' => new WinFactory(),
            'ios' => new IOSFactory(),
        ];

        return $factories[PHP_OS];
    }
}

function client(string $currentOs)
{
    $factory = FactorySelector::select();

    $button = $factory->button();
    $input = $factory->input();
    $textarea = $factory->textArea();
}
