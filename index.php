<?php

class Motorista {
    private string $nome;
    private string $cpf;
    private string $cnh;
    private int $validadeCnh;

    public function __construct(string $nome, string $cpf, string $cnh, int $validadeCnh) {
        $this->setNome($nome);
        $this->setCpf($cpf);
        $this->setCnh($cnh);
        $this->setValidadeCnh($validadeCnh);
    }

    public function setNome(string $nome): void {
        if (empty(trim($nome))) {
            throw new Exception("Erro: O nome do motorista não pode ser vazio.");
        }
        $this->nome = $nome;
    }
    public function getNome(): string { return $this->nome; }

    public function setCpf(string $cpf): void { $this->cpf = $cpf; }
    public function getCpf(): string { return $this->cpf; }

    public function setCnh(string $cnh): void { $this->cnh = $cnh; }
    public function getCnh(): string { return $this->cnh; }

    public function setValidadeCnh(int $validadeCnh): void { $this->validadeCnh = $validadeCnh; }
    public function getValidadeCnh(): int { return $this->validadeCnh; }
}

class Veiculo {
    private string $placa;
    private string $modelo;
    private float $capacidadeTanque;
    private float $combustivelAtual;

    public function __construct(string $placa, string $modelo, float $capacidadeTanque) {
        $this->placa = $placa;
        $this->modelo = $modelo;
        $this->capacidadeTanque = $capacidadeTanque;
        $this->combustivelAtual = 0.0;
    }

    public function setCombustivelAtual(float $litros): void {
        if ($litros < 0) {
            throw new Exception("Erro: O combustível não pode ser negativo.");
        }
        $this->combustivelAtual = min($litros, $this->capacidadeTanque);
    }
    public function getCombustivelAtual(): float { return $this->combustivelAtual; }

    public function getPlaca(): string { return $this->placa; }
    public function getModelo(): string { return $this->modelo; }

    public function abastecer(float $litros): void {
        $novoVolume = $this->combustivelAtual + $litros;
        if ($novoVolume > $this->capacidadeTanque) {
            echo " Aviso: O tanque encheu. Capacidade máxima atingida.\n";
            $this->combustivelAtual = $this->capacidadeTanque;
        } else {
            $this->combustivelAtual = $novoVolume;
        }
        echo " Abastecimento concluído. Combustível atual: {$this->combustivelAtual}L\n";
    }

    public function viajar(float $distancia): bool {
        $consumoNecessario = $distancia / 10.0;

        if ($consumoNecessario > $this->combustivelAtual) {
            $distanciaPossivel = $this->combustivelAtual * 10;
            echo " ERRO: Combustível insuficiente para toda a viagem! O veículo andou apenas {$distanciaPossivel}km e o combustível ACABOU.\n";
            $this->combustivelAtual = 0.0;
            return false;
        } else {
            $this->combustivelAtual -= $consumoNecessario;
            echo " Viagem de {$distancia}km concluída com sucesso. Combustível consumido: {$consumoNecessario}L.\n";
            return true;
        }
    }
}

class Viagem {
    private string $destino;
    private float $distanciaTotal;
    private Motorista $motorista;
    private Veiculo $veiculo;

    public function __construct(string $destino, float $distanciaTotal, Motorista $motorista, Veiculo $veiculo) {
        $this->destino = $destino;
        $this->distanciaTotal = $distanciaTotal;
        $this->motorista = $motorista;
        $this->veiculo = $veiculo;
    }

    public function iniciarViagem(): void {
        if ($this->motorista->getValidadeCnh() < 2024) {
            echo " FALHA AO INICIAR: A CNH do motorista {$this->motorista->getNome()} está vencida (Ano: {$this->motorista->getValidadeCnh()}).\n";
            return;
        }

        echo " Iniciando rota para {$this->destino} com o motorista {$this->motorista->getNome()}\n";
        
        $sucesso = $this->veiculo->viajar($this->distanciaTotal);
        
        if ($sucesso) {
            echo " STATUS: Chegamos ao destino!\n";
        } else {
            echo " STATUS: A viagem foi interrompida na metade do caminho.\n";
        }
    }

    public function gerarRelatorio(): void {
        echo "\n-------- RELATÓRIO DE VIAGEM ---------\n";
        echo " Destino: {$this->destino} Distância: {$this->distanciaTotal}km\n";
        echo " Motorista: {$this->motorista->getNome()} | CNH: {$this->motorista->getCnh()}\n";
        echo " Veículo: {$this->veiculo->getModelo()} | Placa: {$this->veiculo->getPlaca()}\n";
        echo "\n";
    }
}

if (php_sapi_name() !== 'cli') echo "<pre>";

try {
    $motorista1 = new Motorista("Carlos Silva", "109.122.492-74", "100256989", 2023);
    $motorista2 = new Motorista("joao reis", "705.686.127-08", "986694024", 2026);

    $veiculo1 = new Veiculo("jyg-6734", "Fiat toro", 300);
    $veiculo2 = new Veiculo("bkb-9876", "Fiat uno", 80);

    echo "=== TENTATIVA COM CNH VENCIDA ===\n";
    $viagem1 = new Viagem("São Paulo", 500, $motorista1, $veiculo1);
    $viagem1->gerarRelatorio();
    $viagem1->iniciarViagem();

    echo "\n=== VIAGEM VÁLIDA E ABASTECIMENTO ===\n";
    $viagem2 = new Viagem("Belo Horizonte", 450, $motorista2, $veiculo2);
    
    $viagem2->gerarRelatorio();
    
    $veiculo2->abastecer(60); 
    
    $viagem2->iniciarViagem();

    echo "\n=== RESULTADO FINAL ===\n";
    $litrosRestantes = number_format($veiculo2->getCombustivelAtual(), 2);
    echo "STATUS FINAL DO COMBUSTÍVEL DO {$veiculo2->getModelo()}: {$litrosRestantes} Litros restantes no tanque.\n";

} catch (Exception $e) {
    echo "Ocorreu um erro no sistema: " . $e->getMessage() . "\n";
}

if (php_sapi_name() !== 'cli') echo "</pre>";

?>