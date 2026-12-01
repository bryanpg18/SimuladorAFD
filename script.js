'use strict';

const form = document.querySelector('#simulatorForm');
const wordInput = document.querySelector('#wordInput');
const result = document.querySelector('#result');
const traceBody = document.querySelector('#traceBody');
const traceSummary = document.querySelector('#traceSummary');
const stateElements = {
    S: document.querySelector('#stateS'),
    A: document.querySelector('#stateA'),
};

function setCurrentState(state) {
    for (const [name, element] of Object.entries(stateElements)) {
        element.classList.toggle('active-state', name === state);
    }
}

function addTraceRow({ step, symbol, currentState, transition, nextState, invalid = false }) {
    const row = document.createElement('tr');
    if (invalid) {
        row.classList.add('invalid-row');
    }

    const values = [step, symbol, currentState, transition, nextState];
    for (const [index, value] of values.entries()) {
        const cell = document.createElement(index === 0 ? 'th' : 'td');
        if (index === 0) {
            cell.scope = 'row';
        }

        if (index === 3 && value !== '—') {
            const code = document.createElement('code');
            code.textContent = value;
            cell.append(code);
        } else {
            cell.textContent = value;
        }

        row.append(cell);
    }

    traceBody.append(row);
}

function showResult(accepted, title, description) {
    result.className = `result-box ${accepted ? 'result-accepted' : 'result-rejected'}`;
    result.replaceChildren();

    const icon = document.createElement('span');
    icon.className = 'result-icon';
    icon.setAttribute('aria-hidden', 'true');
    icon.textContent = accepted ? '✓' : '×';

    const content = document.createElement('div');
    const heading = document.createElement('strong');
    heading.textContent = title;
    const detail = document.createElement('p');
    detail.textContent = description;
    content.append(heading, detail);
    result.append(icon, content);
}

function processWord(word) {
    traceBody.replaceChildren();
    let state = 'S';
    let countOfA = 0;
    let invalidSymbol = null;

    addTraceRow({
        step: 0,
        symbol: '—',
        currentState: '—',
        transition: 'início',
        nextState: 'S',
    });

    for (const [index, symbol] of Array.from(word).entries()) {
        const currentState = state;
        if (symbol !== 'a' && symbol !== 'b') {
            invalidSymbol = symbol;
            addTraceRow({
                step: index + 1,
                symbol: symbol === ' ' ? 'espaço' : symbol,
                currentState,
                transition: 'símbolo fora de Σ',
                nextState: '—',
                invalid: true,
            });
            break;
        }

        if (symbol === 'a') {
            state = state === 'S' ? 'A' : 'S';
            countOfA += 1;
        }

        addTraceRow({
            step: index + 1,
            symbol,
            currentState,
            transition: `${currentState} —${symbol}→ ${state}`,
            nextState: state,
        });
    }

    setCurrentState(state);
    const accepted = invalidSymbol === null && state === 'S';
    const wordDescription = word.length === 0 ? 'ε (palavra vazia)' : `“${word}”`;
    traceSummary.textContent = invalidSymbol === null
        ? `${wordDescription} · ${countOfA} ${countOfA === 1 ? 'letra a' : 'letras a'} · estado final ${state}`
        : `${wordDescription} · processamento interrompido por símbolo inválido`;

    if (invalidSymbol !== null) {
        const printableSymbol = invalidSymbol === ' ' ? 'espaço' : `“${invalidSymbol}”`;
        showResult(false, 'REJEITADA', `${printableSymbol} não pertence ao alfabeto Σ = {a, b}.`);
        return;
    }

    if (accepted) {
        showResult(true, 'ACEITA', `A palavra terminou no estado final S, com ${countOfA} ${countOfA === 1 ? 'letra a' : 'letras a'}.`);
        return;
    }

    showResult(false, 'REJEITADA', `A palavra terminou no estado A, com quantidade ímpar de letras a (${countOfA}).`);
}

form.addEventListener('submit', (event) => {
    event.preventDefault();
    processWord(wordInput.value);
});

for (const button of document.querySelectorAll('.example-button')) {
    button.addEventListener('click', () => {
        wordInput.value = button.dataset.word;
        processWord(wordInput.value);
        wordInput.focus();
    });
}
