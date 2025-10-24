<?php 

class ObjetivoProposta {

    private int $id;
    private string $descricao;
    private bool $ativo;

    public function __construct(int $id, string $descricao, bool $ativo){
        $this->id = $id;
        $this->descricao = $descricao;
        $this->ativo = $ativo;
    }

    public function getId(): int {
        return $this->id;
    }

    public function setId(int $id): void {
        $this->id = $id;
    }

    public function getDescricao(): string {
        return $this->descricao;
    }

    public function setDescricao(string $descricao): void {
        $this->descricao = $descricao;
    }

    public function getAtivo(): bool {
        return $this->ativo;
    }

    public function setAtivo(bool $ativo): void{
        $this->ativo = $ativo;
    }

}

?>