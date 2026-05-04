const KEY = 'my-notes';

const noteInput = document.getElementById('note');
const saveBtn = document.getElementById('saveBtn');
const clearBtn = document.getElementById('clearBtn');
const checkBtn = document.getElementById('checkBtn');
const statusText = document.getElementById('status');
const notesList = document.getElementById('notesList');

function getNotes() {
    return JSON.parse(localStorage.getItem(KEY) || '[]');
}

function saveNotes(notes) {
    localStorage.setItem(KEY, JSON.stringify(notes));
}

function renderNotes() {
    const notes = getNotes();
    notesList.innerHTML = '';
    notes.forEach((text, i) => {
        const li = document.createElement('li');
        li.textContent = text;
        const del = document.createElement('button');
        del.textContent = 'Удалить';
        del.onclick = () => {
            const updated = getNotes();
            updated.splice(i, 1);  // БЫЛО: updateSplice — исправлено
            saveNotes(updated);
            renderNotes();
        };
        li.appendChild(del);
        notesList.appendChild(li);
    });
}

// Загрузка страницы — показать заметки
window.addEventListener('load', () => {
    renderNotes();
});

// Сохранить заметку
saveBtn.addEventListener('click', () => {
    const text = noteInput.value.trim();
    if (!text) return;
    const notes = getNotes();
    notes.push(text);
    saveNotes(notes);
    noteInput.value = '';
    renderNotes();
});

// Очистить поле ввода (исправлено — было не обработано)
clearBtn.addEventListener('click', () => {
    noteInput.value = '';
});

// Проверить сеть (исправлено — была перепутана логика)
checkBtn.addEventListener('click', () => {
    statusText.textContent = navigator.onLine ? 'Онлайн!' : 'Офлайн!';
});

// Регистрация Service Worker
if ('serviceWorker' in navigator) {
    navigator.serviceWorker
        .register('./sw.js')
        .then(() => {
            statusText.textContent = 'SW зарегистрирован';
        })
        .catch(() => {
            statusText.textContent = 'Запустите через localhost!';
        });
}