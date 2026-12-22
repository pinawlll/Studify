// Alpine.js inisialisasi global
import alpine from 'alpinejs';
import { createCommandPalette } from './command-palette';
import { createNoteEditor } from './note-editor';
import { clearUserDrafts } from './offline-draft';

window.Alpine = alpine;
window.createCommandPalette = createCommandPalette;
window.createNoteEditor = createNoteEditor;
window.clearStudifyUserDrafts = (userId) => clearUserDrafts(window.localStorage, userId);

alpine.start();
