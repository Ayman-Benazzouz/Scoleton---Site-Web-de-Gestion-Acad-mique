<?php

namespace App\Scoleton\Modele\DataObject;

class AgregationModuleCoefficient extends AbstractDataObject
{
    private Agregation $agregation;
    private Module $module;
    private int $coefficient;

    public function __construct(Agregation $agregation, Module $module, int $coefficient) {
        $this->agregation = $agregation;
        $this->module = $module;
        $this->coefficient = $coefficient;
    }

    public function getAgregation(): Agregation
    {
        return $this->agregation;
    }

    public function setAgregation(Agregation $agregation): void
    {
        $this->agregation = $agregation;
    }

    public function getModule(): Module
    {
        return $this->module;
    }

    public function setModule(Module $module): void
    {
        $this->module = $module;
    }

    public function getCoefficient(): int
    {
        return $this->coefficient;
    }

    public function setCoefficient(int $coefficient): void
    {
        $this->coefficient = $coefficient;
    }
}