<?php

namespace App\Model;

class Lead
{
    public const ESTAT_NOU = 'nou';
    public const ESTAT_CONTACTAT = 'contactat';
    public const ESTAT_TANCAT = 'tancat';
    public const IMPORTANT_NO = 0;
    public const IMPORTANT_SI = 1;

    public const SERVEIS = ['Web', 'App mòbil', 'SEO', 'Cloud'];

    public function __construct(
        private string $nom = '',
        private string $email = '',
        private ?string $telefon = null,
        private ?string $empresa = null,
        private array|string $serveis = [],
        private float $pressupost = 0.0,
        private ?string $missatge = null,
        private ?string $document = null,
        private ?int $id = null,
        private string $estat = self::ESTAT_NOU,
        private int $important = 0,
        private bool $arxivat = false
    ) {
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getEmpresa(): ?string
    {
        return $this->empresa;
    }

    public function getTelefon(): ?string
    {
        return $this->telefon;
    }

    public function getServeis(): array
    {
        return is_string($this->serveis)
            ? (json_decode($this->serveis, true) ?? [])
            : $this->serveis;
    }

    public function getPressupost(): float
    {
        return $this->pressupost;
    }

    public function getMissatge(): ?string
    {
        return $this->missatge;
    }

    public function getDocument(): ?string
    {
        return $this->document;
    }

    public function getEstat(): string
    {
        return $this->estat;
    }
    public function getImportant(): int
    {
        return $this->important;
    }

    public function isArxivat(): bool
    {
        return $this->arxivat;
    }

    // Arxiva o desarxiva el lead (canvia el valor actual)
    public function canviarArxivat(): void
    {
        $this->arxivat = !$this->arxivat;
    }

    public function avancarEstat(): void
    {
        $this->estat = match ($this->estat) {
            self::ESTAT_NOU => self::ESTAT_CONTACTAT,
            self::ESTAT_CONTACTAT => self::ESTAT_TANCAT,
            default => self::ESTAT_TANCAT
        };
    }
    public function marcarImportant(): void
    {
        $this->important = match ($this->important){
            self::IMPORTANT_NO => self::IMPORTANT_SI,
            self::IMPORTANT_SI => self::IMPORTANT_NO,
        };
    }
    // toArray(): lo usa prova-model.php (4.3) y lo nombra el 8.1, pero en los apuntes falta en el 4.1.
    // Objeto → array con una clave por columna de la tabla leads.
    public function toArray(): array
    {
        return [
            'nom'        => $this->nom,
            'email'      => $this->email,
            'telefon'    => $this->telefon,
            'empresa'    => $this->empresa,
            'serveis'    => json_encode($this->getServeis(), JSON_UNESCAPED_UNICODE),
            'pressupost' => $this->pressupost,
            'missatge'   => $this->missatge,
            'document'   => $this->document,
            'estat'      => $this->estat,
            'important'  => $this->important,
            'arxivat'    => $this->arxivat,
        ];
    }
}
