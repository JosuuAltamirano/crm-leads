<?php

namespace App\Model;

class Nota
{

    public function __construct(
        private ?int $id = null,
        private int $lead_id = 0,
        private int $usuari_id = 0,
        private ?string $text = '',
        private ?string $data_creacio = null,
        private ?string $autor = null
    ) {}

    public function getId(): ?int
    {
        return $this->id;
    }
        public function getLeadId(): int
    {
        return $this->lead_id;
    }
    public function getUsuariId(): int
    {
        return $this->usuari_id;
    }
    public function getText(): ?string
    {
        return $this->text;
    }
    public function getDataCreacio(): ?string{
        return $this->data_creacio;
    }
    public function getAutor(): ?string
    {
        return $this->autor;
    }


}
