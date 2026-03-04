<?php
//1
$salarios = [2500, 3200, 1800, 4500, 2900, 3700];
//soma dos valores
    $soma = array_sum ($salarios);
    echo $soma, "\n";

//media
    $media = array_sum ($salarios) / count ($salarios);
    echo $media, "\n";
//Maior e menor
    $maior = max ($salarios) ;
    echo "o maior valor eh: ",$maior,"\n";
    $menor = min ($salarios);
    echo "o menor valor eh: ",$menor, "\n";

//2
    $idade = [12,18,25,15,30,17,21,16];
    $valor = 18;
    $resultado = array_filter ($idade, function($idade){
    return $idade >= 18;
    });
    $maiores = array_values($resultado);
    print_r ($maiores);


//3


    $valor = [100,250,80,320,150];
    $desconto = 0.10;
    
        $precodesconto = array_map(function($preco) use ($desconto){
            return $preco - ($preco * $desconto);
     }, $valor);   
     
     print_r ($precodesconto);

//4


        $alunos = [
            "Joao" => [3.2, 6.6, 8.2],
            "Jose" => [7.7, 10, 7.5],
            "Rodrigo" => [8.9, 9.8, 9.8],
            "Eduardo" => [10, 6.1, 7]
        ];

            foreach ($alunos as $nome => $notas) {
                $media = array_sum($notas) / count($notas);

                echo "A média de $nome é: " . number_format($media, 2) . "\n";

                if ($media >= 7) {
                    echo "Aprovado\n\n";
                } else {
                    echo "Reprovado\n\n";
                }
            }


//5

    $Estoque = ['Camiseta' => 50, 'Calça' => 30,'Tenis'=> 15,'Boné' => 80, 'Meia'=> 100];
    print_r (array_keys($Estoque));
    Print_R (array_values($Estoque));


//6

    $disciplinas = ['PHP', 'JavaScript', 'Python', 'Java'];
    $notas = [8.5,7.0,9.2,6.8];
    array_combine($disciplinas, $notas);
    print_r (array_combine($disciplinas, $notas));

    /*A diferenca de Array_combine e Array_merge eh que o primeiro combina os elementos de dois 
     arrays em um array associativo, onde os elementos do primeiro array se tornam as chaves 
     e os elementos do segundo array se tornam os valores. O segundo, por outro lado, mescla 
     os elementos de dois ou mais arrays em um único array, preservando as chaves numéricas 
     e associativas. */
     

//7
    $itens = [
        ['nome'=> 'Mouse', 'preco' => 50],
        ['nome'=> 'Teclado', 'preco' => 120],
        ['nome'=> 'Monitor', 'preco' => 900],
        ['nome'=> 'Headset', 'preco' => 200]
        ];

        $total = array_reduce($itens, function($total, $item){
            return $total + $item['preco'];
        }, 0);
        echo "O valor total dos itens é: R$ " . number_format($total, 2) . "\n";

