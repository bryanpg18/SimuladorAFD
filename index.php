<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Simulador de um autômato finito determinístico que reconhece palavras com quantidade par de letras a.">
    <title>Simulador de AFD</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>
    <main class="page-shell">
        <header class="page-header">
            <div class="brand-mark" aria-hidden="true">AFD</div>
            <div>
                <p class="eyebrow">Linguagens formais e autômatos</p>
                <h1>Simulador de AFD</h1>
                <p class="subtitle">Descubra se uma palavra tem uma quantidade par de letras <strong>a</strong>.</p>
            </div>
        </header>

        <section class="definition-card" aria-labelledby="language-title">
            <div>
                <p class="eyebrow">Linguagem reconhecida</p>
                <h2 id="language-title">L = { w ∈ {a,b}* | w tem quantidade par de a }</h2>
                <p>O alfabeto é Σ = {a, b}. A palavra vazia ε também é aceita, pois contém zero letras <strong>a</strong>.</p>
            </div>
            <div class="alphabet-badge"><span>Σ</span><strong>{ a, b }</strong></div>
        </section>

        <div class="main-grid">
            <section class="panel simulator-panel" aria-labelledby="input-title">
                <div class="section-heading">
                    <div>
                        <p class="eyebrow">Experimente</p>
                        <h2 id="input-title">Palavra de entrada</h2>
                    </div>
                    <span class="step-badge">AFD determinístico</span>
                </div>

                <form id="simulatorForm" novalidate>
                    <label for="wordInput">Digite uma palavra usando apenas a e b</label>
                    <div class="input-row">
                        <input id="wordInput" name="word" type="text" autocomplete="off" spellcheck="false" placeholder="Ex.: aabb" aria-describedby="inputHint">
                        <button class="primary-button" type="submit">Processar palavra</button>
                    </div>
                    <p class="hint" id="inputHint">Deixe o campo vazio para testar ε (palavra vazia).</p>
                </form>

                <div class="examples" aria-label="Exemplos para testar">
                    <span>Testes rápidos:</span>
                    <button type="button" class="example-button" data-word="aabb">aabb</button>
                    <button type="button" class="example-button" data-word="aba">aba</button>
                    <button type="button" class="example-button" data-word="bbb">bbb</button>
                    <button type="button" class="example-button" data-word="aab">aab</button>
                    <button type="button" class="example-button" data-word="">ε</button>
                </div>

                <div id="result" class="result-box result-idle" role="status" aria-live="polite">
                    <span class="result-icon" aria-hidden="true">?</span>
                    <div>
                        <strong>Aguardando entrada</strong>
                        <p>Digite uma palavra para acompanhar o processamento.</p>
                    </div>
                </div>

                <div class="trace-heading">
                    <div>
                        <p class="eyebrow">Execução</p>
                        <h3>Passo a passo</h3>
                    </div>
                    <span id="traceSummary" class="trace-summary">Nenhuma palavra processada</span>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th scope="col">Passo</th>
                                <th scope="col">Símbolo</th>
                                <th scope="col">Estado atual</th>
                                <th scope="col">Transição</th>
                                <th scope="col">Próximo estado</th>
                            </tr>
                        </thead>
                        <tbody id="traceBody">
                            <tr class="empty-row"><td colspan="5">O processamento aparecerá aqui.</td></tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <aside class="panel theory-panel" aria-labelledby="automaton-title">
                <div class="section-heading">
                    <div>
                        <p class="eyebrow">Como funciona</p>
                        <h2 id="automaton-title">Grafo do autômato</h2>
                    </div>
                </div>

                <div class="graph-wrap">
                    <svg class="automaton-graph" viewBox="0 0 440 250" role="img" aria-labelledby="graphTitle graphDescription">
                        <title id="graphTitle">Autômato finito determinístico para quantidade par de a</title>
                        <desc id="graphDescription">O estado S é inicial e final. Ao ler a, alterna entre S e A. Ao ler b, permanece no mesmo estado.</desc>
                        <defs>
                            <marker id="arrow" markerWidth="9" markerHeight="9" refX="7" refY="4.5" orient="auto">
                                <path d="M0,0 L9,4.5 L0,9 Z" fill="currentColor"></path>
                            </marker>
                        </defs>
                        <path class="edge" d="M 28 126 L 82 126" marker-end="url(#arrow)"></path>
                        <path class="edge" d="M 129 93 C 176 36, 264 36, 311 93" marker-end="url(#arrow)"></path>
                        <text class="edge-label" x="220" y="48">a</text>
                        <path class="edge" d="M 310 159 C 263 218, 176 218, 129 159" marker-end="url(#arrow)"></path>
                        <text class="edge-label" x="220" y="218">a</text>
                        <path class="edge" d="M 90 94 C 54 43, 143 30, 136 82" marker-end="url(#arrow)"></path>
                        <text class="edge-label" x="110" y="35">b</text>
                        <path class="edge" d="M 310 94 C 274 43, 363 30, 356 82" marker-end="url(#arrow)"></path>
                        <text class="edge-label" x="330" y="35">b</text>
                        <g id="stateS" class="state active-state">
                            <circle class="state-circle" cx="110" cy="126" r="34"></circle>
                            <circle class="accepting-ring" cx="110" cy="126" r="27"></circle>
                            <text class="state-name" x="110" y="131">S</text>
                            <text class="state-caption" x="110" y="178">inicial e final · par</text>
                        </g>
                        <g id="stateA" class="state">
                            <circle class="state-circle" cx="330" cy="126" r="34"></circle>
                            <text class="state-name" x="330" y="131">A</text>
                            <text class="state-caption" x="330" y="178">ímpar</text>
                        </g>
                    </svg>
                </div>

                <div class="state-legend">
                    <div><span class="legend-dot legend-even"></span><span><strong>S</strong> — quantidade par de a; estado inicial e de aceitação.</span></div>
                    <div><span class="legend-dot legend-odd"></span><span><strong>A</strong> — quantidade ímpar de a.</span></div>
                </div>

                <h3 class="transition-title">Tabela de transições</h3>
                <div class="table-wrap transition-table-wrap">
                    <table class="transition-table">
                        <thead><tr><th scope="col">Estado</th><th scope="col">Com a</th><th scope="col">Com b</th></tr></thead>
                        <tbody>
                            <tr><th scope="row">→ *S</th><td>A</td><td>S</td></tr>
                            <tr><th scope="row">A</th><td>S</td><td>A</td></tr>
                        </tbody>
                    </table>
                </div>
                <p class="grammar-note"><strong>Gramática do enunciado:</strong> S → bS | aA | ε; A → bA | aS. A regra ε em S torna a palavra vazia aceita.</p>
            </aside>
        </div>

        <footer class="page-footer">Equipe 4 · Autômato Finito Determinístico.</footer>
        <footer class="page-footer">Trabalho da Disciplina Linguagens Formais e Autômatos.</footer>
    </main>
</body>
</html>
