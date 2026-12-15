# Dashboard HxH

O Dashboard HxH é um painel web para acompanhar indicadores de uma operação de cobrança. A ideia é reunir as informações de promessas de pagamento, valores negociados e acordos em uma tela fácil de consultar, ajudando a equipe a acompanhar os resultados ao longo do dia.

O projeto combina uma interface em HTML, CSS e JavaScript com uma API em PHP. O navegador apresenta os indicadores, enquanto o backend consulta o banco e entrega os resultados de cada carteira. Essa divisão mantém as credenciais no servidor e facilita a manutenção das consultas e da interface.

A estrutura visual e a conexão com o banco já estão implementadas. O projeto segue em desenvolvimento, com parte dos gráficos e funcionalidades ainda usando dados de demonstração.

## O que o painel apresenta

Há páginas para quatro carteiras:

| Carteira | Página | Identificador na API |
| --- | --- | --- |
| Santander — Veículos | `public/santander.html` | `VEICULOS` |
| RCI | `public/rci.html` | `RCI` |
| SIM CP | `public/sim-cp.html` | `SIM CP` |
| SIM Consumer | `public/sim-consumer.html` | `SIM CONSUMER` |

Cada tela reúne cards de quantidade de promessas, valor das promessas, ticket médio (TKM) e valor de honorários. O layout também possui gráficos para comparação mensal, resultados dos últimos dias, acompanhamento de acordos e evolução dos valores.

A interface oferece tema claro e escuro, escolha de cores e preferências salvas no navegador. Os dados recebidos da API são formatados no padrão brasileiro, com valores monetários em reais.

## Como funciona por trás da tela

O frontend usa Alpine.js nas interações da interface e Chart.js na construção dos gráficos. No backend, o PHP utiliza PDO para se conectar ao MySQL ou ao SQL Server, de acordo com a configuração do ambiente.

O fluxo de carregamento é simples:

1. A pessoa abre a página da carteira que deseja acompanhar.
2. O arquivo `dashboard-api.js` identifica a carteira e consulta `api/dashboard.php`.
3. A API valida a carteira e chama as consultas de `DashboardRepository.php`.
4. O backend devolve os resultados em JSON.
5. O JavaScript atualiza os cards e os gráficos que receberam dados.

A consulta acontece ao abrir a página e se repete a cada 60 segundos enquanto a aba está visível. O intervalo pode ser ajustado em `INTERVALO_ATUALIZACAO_MS`, no arquivo `public/build/js/dashboard-api.js`.

## Estágio atual do projeto

Para interpretar os números da tela, vale conhecer o que já está integrado:

- **Resumo dos indicadores:** possui uma consulta SQL nas tabelas `CO131` e `AU135`, filtrada pela carteira selecionada. O período ainda está fixo em `buscarResumo()`: de 25/11/2026, inclusive, até 26/11/2026, exclusive.
- **Cards de Hoje e Ontem:** estão no layout, mas a API retorna apenas um resumo. O JavaScript aplica esse mesmo resultado aos cards com títulos correspondentes, sem separar os dois períodos.
- **Gráficos e acordos em tempo real:** os métodos do backend ainda retornam listas vazias ou valores nulos. Os gráficos são inicializados com dados aleatórios de demonstração. A seção chamada “Acordos tempo real” ainda está em desenvolvimento.
- **Falhas de conexão:** a tela mantém os valores já exibidos e registra um aviso no console. Por isso, os números visíveis podem ser demonstrativos ou de uma consulta anterior.
- **Autenticação:** telas de login, cadastro e recuperação de senha, ainda estão em desenvolvimento, e o backend ainda não implementa autenticação nem controle de acesso na API.

## Organização do código

```text
dashboard-hxh/
├── public/
│   ├── api/
│   │   ├── dashboard.php       # Indicadores por carteira
│   │   └── health.php          # Verificação da conexão com o banco
│   ├── auth/                  # Telas de autenticação
│   ├── build/
│   │   ├── css/               # Estilos da interface
│   │   └── js/
│   │       ├── dashboard-api.js # Integração da tela com a API
│   │       └── script.js       # Configuração dos gráficos
│   ├── img/                   # Imagens e logos
│   ├── santander.html
│   ├── rci.html
│   ├── sim-cp.html
│   └── sim-consumer.html
├── src/
│   ├── Config/Env.php         # Carregamento das variáveis de ambiente
│   ├── Database/Connection.php # Conexão via PDO
│   ├── Repositories/DashboardRepository.php # Consultas SQL
│   └── bootstrap.php          # Inicialização do backend
└── README.md
```

As consultas ficam concentradas no repositório, enquanto a conexão e a leitura das configurações possuem classes próprias. Assim, é possível ajustar uma regra de negócio sem misturar SQL com o HTML das páginas.

## Como executar localmente

Você precisa de PHP 8.1 ou superior, acesso ao banco da operação e do driver PDO correspondente: `pdo_mysql` para MySQL ou `pdo_sqlsrv` para SQL Server, com suas dependências instaladas. As bibliotecas JavaScript carregadas por CDN também precisam de acesso à internet.

### 1. Configurar a conexão

Crie ou ajuste o arquivo `.env` na raiz do projeto com as informações do seu ambiente. Se ele já estiver configurado, preserve os dados existentes.

Exemplo para MySQL:

```env
DB_DRIVER=mysql
DB_HOST=localhost
DB_PORT=3306
DB_NAME=nome_do_banco
DB_USER=usuario
DB_PASSWORD=senha
```

Exemplo para SQL Server:

```env
DB_DRIVER=sqlsrv
DB_HOST=localhost
DB_PORT=1433
DB_NAME=nome_do_banco
DB_USER=usuario
DB_PASSWORD=senha
DB_ENCRYPT=true
DB_TRUST_SERVER_CERTIFICATE=false
```

O `.env` está no `.gitignore` e deve permanecer fora do versionamento. Prefira um usuário de banco com permissão de leitura nas tabelas necessárias.

O projeto não inclui scripts de criação ou carga do banco. Para carregar os indicadores, o ambiente precisa ter as tabelas e colunas usadas pela consulta, ou o SQL deve ser adaptado ao seu modelo de dados.

### 2. Iniciar o servidor

Na raiz do projeto, execute:

```bash
php -S localhost:8080 -t public
```

Abra [http://localhost:8080/santander.html](http://localhost:8080/santander.html). As outras carteiras podem ser acessadas pelos caminhos `/rci.html`, `/sim-cp.html` e `/sim-consumer.html`.

Não há um arquivo `index.html` nesta versão, então o acesso deve usar o caminho de uma das páginas.

### 3. Conferir a integração

- [Teste de conexão](http://localhost:8080/api/health.php): deve retornar `"database":"connected"` quando a conexão estiver funcionando.
- [Dados da carteira Veículos](http://localhost:8080/api/dashboard.php?carteira=VEICULOS): mostra o JSON utilizado pelo painel.

O teste de conexão executa um `SELECT 1`. Para conferir também as tabelas e a consulta do projeto, valide o retorno da API do dashboard. Em caso de falha, os detalhes do erro são registrados no log do servidor PHP.

## Onde evoluir as consultas

O ponto de partida é `src/Repositories/DashboardRepository.php`. Cada método corresponde a uma parte da tela:

| Método | Responsabilidade |
| --- | --- |
| `buscarResumo()` | Quantidade e valor das promessas, TKM e honorários |
| `buscarComparacaoMensal()` | Comparação entre os meses |
| `buscarUltimosDias()` | Resultados dos últimos dias |
| `buscarAcordosTempoReal()` | Total e histórico de acordos |
| `buscarGraficoLinha()` | Série exibida no gráfico de linha |

Os gráficos recebem arrays `labels` e `valores`. O auxiliar `converterParaGrafico()` transforma linhas com as colunas `rotulo` e `valor` nesse formato. Para os filtros SQL, use parâmetros, seguindo o padrão da consulta de resumo.

Os próximos passos para completar a integração são separar os períodos de hoje e ontem, implementar as consultas dos gráficos e conectar as telas de autenticação a um controle de acesso no servidor.
