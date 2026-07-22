<?php

namespace GenHTML;

class DanfseLayout
{
    public static function build($nfseData): array
    {
        $infNfse = $nfseData->infNfse ?? "-";
        $dps     = $infNfse->dps ?? "-";
        $infDps  = $dps->infDps ?? "-";

        $emitente       = $infNfse->emitente ?? "-";
        $tomadorDto     = $infDps->tomador ?? "-";
        $intermediarioDto = $infDps->intermediario ?? "-";
        $servicoDto     = $infDps->servico ?? "-";

        /*
        |--------------------------------------------------------------------------
        | DADOS DA NFS-e
        |--------------------------------------------------------------------------
        */

        $data = [

            'tpAmb'        => $infDps->tipoAmbiente ?? "-",

            'numero'       => $infNfse->numeroNfse ?? "-",

            'serie'        => $infDps->serie ?? "-",

            'dataEmissao' => date('d/m/Y', strtotime($infNfse->dataProcessamento)),

            'horaEmissao' => date('H:i:s', strtotime($infNfse->dataProcessamento)),

            'ambiente' => $infDps->tipoAmbiente === \Nfse\Enums\TipoAmbiente::Producao ? 'Produção' : 'Homologação',

            'chave' => $chave = isset($infNfse->id)
                ? preg_replace('/\D/', '', $infNfse->id)
                : "-",

            'urlConsulta' => isset($chave)
                ? 'https://www.nfse.gov.br/ConsultaPublica/?tpc=1&chave='.$chave
                : "-",
        ];

        /*
        |--------------------------------------------------------------------------
        | PRESTADOR
        |--------------------------------------------------------------------------
        */

        $prestador = [

            'razaoSocial'  => $emitente->nome ?? "-",

            'nomeFantasia' => $emitente->nomeFantasia ?? "-",

            'cnpj'         => $emitente->cnpj ?? "-",

            'im'           => $emitente->inscricaoMunicipal ?? "-",

            'logradouro'   => $emitente->endereco->logradouro ?? "-",

            'numero'       => $emitente->endereco->numero ?? "-",

            'complemento'  => $emitente->endereco->complemento ?? "-",

            'bairro'       => $emitente->endereco->bairro ?? "-",

            'municipio'    => $emitente->endereco->codigoMunicipio ?? "-",

            'uf'           => $emitente->endereco->uf ?? "-",

            'cep'          => $emitente->endereco->cep ?? "-",

            'pais'         => 'Brasil',

            'telefone'     => $emitente->telefone ?? "-",

            'email'        => $emitente->email ?? "-",

        ];

        /*
        |--------------------------------------------------------------------------
        | TOMADOR
        |--------------------------------------------------------------------------
        */

        $tomador = [

            'nome'            => $tomadorDto->nome ?? "-",

            'cpfCnpj'         => ($tomadorDto->cnpj ?? "-")
                                    ?: ($tomadorDto->cpf ?? "-"),

            'docEstrangeiro'  => $tomadorDto->nif ?? "-",

            'logradouro'      => $tomadorDto->endereco->logradouro ?? "-",

            'numero'          => $tomadorDto->endereco->numero ?? "-",

            'complemento'     => $tomadorDto->endereco->complemento ?? "-",

            'bairro'          => $tomadorDto->endereco->bairro ?? "-",

            'municipio'       => $tomadorDto->endereco->codigoMunicipio ?? "-",

            'uf'              => $tomadorDto->endereco->uf ?? "-",

            'cep'             => $tomadorDto->endereco->cep ?? "-",

            'pais'            => 'Brasil',

            'telefone'        => $tomadorDto->telefone ?? "-",

            'email'           => $tomadorDto->email ?? "-",

        ];

        /*
        |--------------------------------------------------------------------------
        | INTERMEDIÁRIO
        |--------------------------------------------------------------------------
        */

        $intermediario = [];

        if ($intermediarioDto) {

            $intermediario = [

                'nome'     => $intermediarioDto->nome ?? "-",

                'cpfCnpj'  => ($intermediarioDto->cnpj ?? "-")
                                ?: ($intermediarioDto->cpf ?? "-"),

                'im'       => $intermediarioDto->inscricaoMunicipal ?? "-",

            ];
        }

        /*
        |--------------------------------------------------------------------------
        | SERVIÇO
        |--------------------------------------------------------------------------
        */

        $servico = [

            'descricao'
                => $servicoDto->codigoServico->descricaoServico ?? "-",

            'cTribNac'
                => $servicoDto->codigoServico->codigoTributacaoNacional ?? "-",

            'cTribMun'
                => $servicoDto->codigoServico->codigoTributacaoMunicipal ?? "-",

            'cnae'
                => $servicoDto->codigoServico->codigoCnae ?? "-",

            'municipioIncidencia'
                => $infNfse->nomeLocalIncidencia ?? "-",

            'localPrestacao'
                => $infNfse->localPrestacao ?? "-",

        ];

        /*
        |--------------------------------------------------------------------------
        | VALORES
        |--------------------------------------------------------------------------
        */

        $valores = [

            'servicos'
                => $infNfse->valores->valorServico
                    ?? $infDps->valores->valorServico
                    ?? "-",

            'deducoes'
                => $infNfse->valores->valorDeducoes
                    ?? $infDps->valores->valorDeducoes
                    ?? "-",

            'baseCalculo'
                => $infNfse->valores->baseCalculo
                    ?? "-",

            'aliquota'
                => $infNfse->valores->aliquota
                    ?? "-",

            'iss'
                => $infNfse->valores->valorIss
                    ?? "-",

            'descIncond'
                => $infNfse->valores->descontoIncondicionado
                    ?? "-",

            'descCond'
                => $infNfse->valores->descontoCondicionado
                    ?? "-",

            'valorLiquido'
                => $infNfse->valores->valorLiquido
                    ?? "-",

            'valorTotal'
                => $infNfse->valores->valorServico
                    ?? $infDps->valores->valorServico
                    ?? "-",

        ];

        /*
        |--------------------------------------------------------------------------
        | TRIBUTOS
        |--------------------------------------------------------------------------
        */

        $tributos = [

            'issRetido'
                => $infDps->tributacao->issRetido ?? "-",

            'pis'
                => $infDps->tributacao->pis ?? "-",

            'cofins'
                => $infDps->tributacao->cofins ?? "-",

            'inss'
                => $infDps->tributacao->inss ?? "-",

            'irrf'
                => $infDps->tributacao->irrf ?? "-",

            'csll'
                => $infDps->tributacao->csll ?? "-",

            'cpp'
                => $infDps->tributacao->cpp ?? "-",

            'outros'
                => $infDps->tributacao->outros ?? "-",

        ];

        /*
        |--------------------------------------------------------------------------
        | INFORMAÇÕES COMPLEMENTARES
        |--------------------------------------------------------------------------
        */

        $informacoesComplementares =
            $infNfse->outrasInformacoes ?? "-";

        /*
        |--------------------------------------------------------------------------
        | RETORNO
        |--------------------------------------------------------------------------
        */

        return [

            'data'                       => $data,

            'prestador'                  => $prestador,

            'tomador'                    => $tomador,

            'intermediario'              => $intermediario,

            'servico'                    => $servico,

            'valores'                    => $valores,

            'tributos'                   => $tributos,

            'informacoesComplementares'  => $informacoesComplementares,

        ];
    }
}