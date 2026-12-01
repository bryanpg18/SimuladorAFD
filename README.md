# Simulador de AFD

Aplicação web interativa para estudar um autômato finito determinístico (AFD). O simulador reconhece palavras que tenham uma quantidade par de letras `a`.

## Linguagem reconhecida

- Alfabeto: `Σ = {a, b}`
- Linguagem: palavras sobre `{a, b}` com quantidade par de `a`
- `S`: estado inicial e de aceitação, representa quantidade par de `a`
- `A`: representa quantidade ímpar de `a`
- A palavra vazia (`ε`) é aceita, pois contém zero letras `a`

| Estado | Com `a` | Com `b` |
| --- | --- | --- |
| `S` | `A` | `S` |
| `A` | `S` | `A` |

## Funcionalidades

- Processa palavras digitadas ou exemplos rápidos.
- Exibe o resultado de aceitação ou rejeição.
- Mostra o processamento passo a passo, com estado e transição de cada símbolo.
- Destaca o estado atual no grafo do autômato.
- Rejeita símbolos que não pertencem ao alfabeto `{a, b}`.
- Permite testar a palavra vazia deixando o campo de entrada em branco.

## Como executar

Não há dependências ou etapa de build. Com PHP instalado, na pasta do projeto execute:

```bash
php -S localhost:8000
```

Acesse [http://localhost:8000](http://localhost:8000) no navegador.

## Arquivos

- `index.php`: estrutura da página e representação visual do autômato.
- `script.js`: simulação do AFD, validação e trilha de execução.
- `style.css`: estilos e layout responsivo.
