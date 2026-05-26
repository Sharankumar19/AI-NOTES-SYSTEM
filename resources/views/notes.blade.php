@extends('layouts.dashboard')

@section('title', 'Notes')
@section('nav-notes-active', 'active')
@section('header-title', 'Notes Management')
@section('header-subtitle', 'Create, search, and summarize with AI')

@section('styles')
        .workspace {
            display: grid;
            grid-template-columns: minmax(280px, 340px) 1fr;
            gap: 1.25rem;
            align-items: start;
        }

        @media (max-width: 960px) {
            .workspace { grid-template-columns: 1fr; }
        }

        .search-card {
            margin-bottom: 1.25rem;
        }

        .search-card .search-label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--text-secondary);
            margin-bottom: 0.75rem;
        }

        .search-row {
            display: flex;
            gap: 0.65rem;
            flex-wrap: wrap;
        }

        .search-input-wrap {
            flex: 1;
            min-width: 200px;
            position: relative;
        }

        .search-input-wrap svg {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            width: 18px;
            height: 18px;
            color: var(--text-muted);
            pointer-events: none;
        }

        .search-input-wrap input {
            width: 100%;
            padding: 0.8rem 1rem 0.8rem 2.75rem;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            background: var(--bg-subtle);
            color: var(--text);
            font-family: inherit;
            font-size: 0.92rem;
            transition: border-color var(--transition), box-shadow var(--transition);
        }

        .search-input-wrap input:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--accent-soft);
            background: var(--surface);
        }

        .notes-scroll {
            max-height: calc(100vh - 380px);
            min-height: 200px;
            overflow-y: auto;
            scrollbar-width: thin;
        }

        .notes-scroll::-webkit-scrollbar { width: 5px; }
        .notes-scroll::-webkit-scrollbar-thumb {
            background: var(--border-strong);
            border-radius: 99px;
        }

        .note-card {
            display: flex;
            gap: 0.85rem;
            padding: 0.85rem 1rem;
            margin-bottom: 0.35rem;
            border-radius: var(--radius);
            cursor: pointer;
            border: 1px solid transparent;
            transition: all var(--transition);
            animation: fadeIn 0.35s ease backwards;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(6px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .note-card:hover {
            background: var(--accent-soft);
            border-color: var(--border);
            transform: translateX(3px);
        }

        .note-card.active {
            background: var(--accent-soft);
            border-color: rgba(79, 70, 229, 0.25);
            box-shadow: inset 3px 0 0 var(--accent);
            animation: scaleIn 0.25s ease;
        }

        .note-card .dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent), #06b6d4);
            margin-top: 0.45rem;
            flex-shrink: 0;
            opacity: 0.6;
        }

        .note-card.active .dot { opacity: 1; }

        .note-card h3 {
            font-size: 0.92rem;
            font-weight: 600;
            letter-spacing: -0.01em;
            line-height: 1.35;
            margin-bottom: 0.2rem;
        }

        .note-card time {
            font-size: 0.75rem;
            color: var(--text-secondary);
        }

        .empty-state {
            text-align: center;
            padding: 2.5rem 1rem;
            color: var(--text-secondary);
        }

        .empty-state svg {
            width: 48px;
            height: 48px;
            margin: 0 auto 0.75rem;
            opacity: 0.4;
        }

        .pager {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.85rem 1.25rem;
            border-top: 1px solid var(--border);
            font-size: 0.8rem;
            color: var(--text-secondary);
        }

        .pager-btns { display: flex; gap: 0.4rem; }

        .editor-panel {
            min-height: 520px;
            display: flex;
            flex-direction: column;
        }

        .editor-head {
            padding: 1.25rem 1.5rem 0;
        }

        .editor-head h2 {
            font-size: 1.35rem;
            font-weight: 650;
            letter-spacing: -0.03em;
        }

        .editor-head p {
            font-size: 0.85rem;
            color: var(--text-secondary);
            margin-top: 0.2rem;
        }

        .editor-form {
            padding: 1.25rem 1.5rem 1.5rem;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .field { margin-bottom: 1.1rem; }

        .field label {
            display: block;
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--text-secondary);
            margin-bottom: 0.45rem;
        }

        .field input,
        .field textarea {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            background: var(--bg-subtle);
            color: var(--text);
            font-family: inherit;
            font-size: 0.95rem;
            transition: border-color var(--transition), box-shadow var(--transition);
        }

        .field input:focus,
        .field textarea:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--accent-soft);
            background: var(--surface);
        }

        .field textarea {
            min-height: 180px;
            resize: vertical;
            line-height: 1.6;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-top: auto;
            padding-top: 0.5rem;
        }

        .summary-card {
            margin: 0 1.5rem 1.5rem;
            padding: 1.15rem 1.25rem;
            border-radius: var(--radius);
            background: var(--accent-soft);
            border: 1px solid var(--border);
            animation: slideUp 0.4s ease;
        }

        .summary-card .label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--accent);
            margin-bottom: 0.6rem;
        }

        .summary-card p {
            font-size: 0.92rem;
            line-height: 1.65;
        }

        .search-results {
            margin-top: 1rem;
            border-top: 1px solid var(--border);
            padding-top: 1rem;
        }

        .search-results h3 {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--text-secondary);
            margin-bottom: 0.65rem;
        }

        .search-hit {
            padding: 0.85rem;
            border-radius: var(--radius-sm);
            cursor: pointer;
            margin-bottom: 0.35rem;
            border: 1px solid transparent;
            transition: all var(--transition);
            animation: slideUp 0.35s ease backwards;
        }

        .search-hit:hover {
            background: var(--accent-soft);
            border-color: var(--border);
            transform: translateX(4px);
        }

        .search-hit .match {
            display: inline-flex;
            font-size: 0.7rem;
            font-weight: 700;
            padding: 0.2rem 0.5rem;
            border-radius: 6px;
            background: var(--success-soft);
            color: var(--success);
            margin-bottom: 0.35rem;
        }

        .search-hit h4 { font-size: 0.9rem; font-weight: 600; margin-bottom: 0.25rem; }
        .search-hit p { font-size: 0.82rem; color: var(--text-secondary); line-height: 1.45; }

        .skeleton {
            height: 64px;
            border-radius: var(--radius);
            background: linear-gradient(90deg, var(--border) 25%, transparent 50%, var(--border) 75%);
            background-size: 200% 100%;
            animation: shimmer 1.2s infinite;
            margin-bottom: 0.5rem;
        }

        @keyframes shimmer {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }

        .editor-panel {
            transition: box-shadow var(--transition);
        }

        .editor-panel:focus-within {
            box-shadow: var(--shadow-md);
        }

        .field input:focus,
        .field textarea:focus {
            transform: translateY(-1px);
        }

        .actions button svg {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
        }

        #newNoteBtn:hover svg {
            transform: rotate(90deg);
        }

        #newNoteBtn svg {
            transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .pager-btns button:not(:disabled):hover svg {
            transform: scale(1.15);
        }

        .search-results {
            animation: slideUp 0.35s ease;
        }
@endsection

@section('content')
    <div class="page-intro">
        <h1>Notes workspace</h1>
        <p>Manage notes with semantic search and AI-powered summaries.</p>
    </div>

    <div class="stats-row" id="statsRow">
        <div class="stat-card">
            <div class="stat-icon indigo">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
            <p class="stat-label">Total notes</p>
            <p class="stat-value" id="statTotal">—</p>
        </div>
        <div class="stat-card">
            <div class="stat-icon emerald">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            </div>
            <p class="stat-label">AI summaries</p>
            <p class="stat-value" id="statSummaries">—</p>
        </div>
        <div class="stat-card">
            <div class="stat-icon amber">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            <p class="stat-label">Current page</p>
            <p class="stat-value" id="statPage">1</p>
        </div>
    </div>

    <section class="card search-card" id="semantic-search">
        <div class="card-body">
            <div class="search-label">
                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                Semantic search
            </div>
            <div class="search-row">
                <div class="search-input-wrap">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" id="searchQuery" placeholder="Ask in natural language — e.g. product launch meeting notes">
                </div>
                <button type="button" class="btn-primary" id="searchBtn">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    Search
                </button>
            </div>
            <div id="searchResults" class="search-results" style="display:none;"></div>
        </div>
    </section>

    <div class="workspace" id="workspace">
        <aside class="card">
            <div class="card-header">
                <h3>Your notes</h3>
                <button type="button" class="btn-ghost btn-icon" id="newNoteBtn" title="New note" aria-label="New note">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                </button>
            </div>
            <div class="card-body" style="padding-top: 0.5rem; padding-bottom: 0;">
                <div id="notesList" class="notes-scroll"></div>
            </div>
            <div class="pager">
                <span id="pageInfo">Page 1</span>
                <div class="pager-btns">
                    <button type="button" class="btn-ghost btn-icon" id="prevPage" aria-label="Previous page">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    </button>
                    <button type="button" class="btn-ghost btn-icon" id="nextPage" aria-label="Next page">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </div>
        </aside>

        <main class="card editor-panel">
            <div class="editor-head">
                <h2 id="formTitle">New note</h2>
                <p id="formSubtitle">Capture ideas — AI will index them for search</p>
            </div>

            <form id="noteForm" class="editor-form">
                <input type="hidden" id="noteId">
                <div class="field">
                    <label for="title">Title</label>
                    <input type="text" id="title" required maxlength="255" placeholder="Give your note a name">
                </div>
                <div class="field">
                    <label for="content">Content</label>
                    <textarea id="content" required placeholder="Start writing…"></textarea>
                </div>
                <div class="actions">
                    <button type="submit" class="btn-primary" id="saveBtn">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                        Save
                    </button>
                    <button type="button" class="btn-ai" id="summaryBtn" disabled>
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        Summarize
                    </button>
                    <button type="button" class="btn-secondary" id="clearBtn">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        Clear
                    </button>
                    <button type="button" class="btn-danger" id="deleteBtn" disabled>
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        Delete
                    </button>
                </div>
            </form>

            <div id="summaryBox" class="summary-card" style="display:none;">
                <div class="label">
                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    AI Summary
                </div>
                <p id="summaryText"></p>
            </div>
        </main>
    </div>
@endsection

@section('scripts')
    <script>
        const API = '/api';
        let currentPage = 1;
        let lastPage = 1;
        let totalNotes = 0;
        let selectedId = null;

        const $ = (id) => document.getElementById(id);

        function toast(msg, isError = false) {
            const el = $('toast');
            el.innerHTML = isError
                ? `<svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>${escapeHtml(msg)}`
                : `<svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>${escapeHtml(msg)}`;
            el.className = 'toast show' + (isError ? ' error' : '');
            setTimeout(() => el.classList.remove('show'), 3200);
        }

        async function api(path, options = {}) {
            const res = await fetch(API + path, {
                headers: { 'Accept': 'application/json', 'Content-Type': 'application/json' },
                ...options,
            });
            const data = await res.json().catch(() => ({}));
            if (!res.ok) {
                const msg = data.message || (data.errors ? JSON.stringify(data.errors) : 'Request failed');
                throw new Error(msg);
            }
            return data;
        }

        function updateStats(meta) {
            totalNotes = meta?.total ?? totalNotes;
            $('statTotal').textContent = totalNotes || '0';
            $('statPage').textContent = meta?.current_page ?? currentPage;
        }

        function showNotesLoading() {
            $('notesList').innerHTML = '<div class="skeleton"></div><div class="skeleton"></div><div class="skeleton"></div>';
        }

        async function loadNotes(page = 1) {
            showNotesLoading();
            const data = await api(`/notes?page=${page}&limit=10`);
            const list = $('notesList');
            list.innerHTML = '';

            const notes = data.data || [];
            if (!notes.length) {
                list.innerHTML = `<div class="empty-state">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <p>No notes yet.<br>Create your first one →</p>
                </div>`;
            } else {
                notes.forEach((note, i) => {
                    const div = document.createElement('article');
                    div.className = 'note-card' + (note.id === selectedId ? ' active' : '');
                    div.style.animationDelay = `${i * 0.04}s`;
                    div.innerHTML = `<span class="dot"></span><div><h3>${escapeHtml(note.title)}</h3><time>${formatDate(note.created_at)}</time></div>`;
                    div.onclick = () => selectNote(note.id);
                    list.appendChild(div);
                });
            }

            currentPage = data.meta?.current_page || page;
            lastPage = data.meta?.last_page || 1;
            $('pageInfo').textContent = `${currentPage} / ${lastPage}`;
            $('prevPage').disabled = currentPage <= 1;
            $('nextPage').disabled = currentPage >= lastPage;
            updateStats(data.meta);
        }

        async function selectNote(id) {
            const data = await api(`/notes/${id}`);
            const note = data.data;
            selectedId = note.id;
            $('noteId').value = note.id;
            $('title').value = note.title;
            $('content').value = note.content;
            $('formTitle').textContent = note.title;
            $('formSubtitle').textContent = `Last updated ${formatDate(note.updated_at)}`;
            $('deleteBtn').disabled = false;
            $('summaryBtn').disabled = false;
            if (note.ai_summary) {
                $('summaryBox').style.display = 'block';
                $('summaryText').textContent = note.ai_summary;
                $('statSummaries').textContent = '1+';
            } else {
                $('summaryBox').style.display = 'none';
            }
            loadNotes(currentPage);
        }

        function clearForm() {
            selectedId = null;
            $('noteId').value = '';
            $('title').value = '';
            $('content').value = '';
            $('formTitle').textContent = 'New note';
            $('formSubtitle').textContent = 'Capture ideas — AI will index them for search';
            $('deleteBtn').disabled = true;
            $('summaryBtn').disabled = true;
            $('summaryBox').style.display = 'none';
            $('searchResults').style.display = 'none';
            loadNotes(currentPage);
        }

        $('noteForm').onsubmit = async (e) => {
            e.preventDefault();
            const btn = $('saveBtn');
            const payload = { title: $('title').value.trim(), content: $('content').value.trim() };
            btn.disabled = true;
            btn.innerHTML = '<span class="loading"></span> Saving';
            try {
                if (selectedId) {
                    await api(`/notes/${selectedId}`, { method: 'PUT', body: JSON.stringify(payload) });
                    toast('Note updated');
                } else {
                    const data = await api('/notes', { method: 'POST', body: JSON.stringify(payload) });
                    selectedId = data.data.id;
                    toast('Note created');
                }
                await loadNotes(currentPage);
                if (selectedId) await selectNote(selectedId);
            } catch (err) {
                toast(err.message, true);
            } finally {
                btn.disabled = false;
                btn.textContent = 'Save';
            }
        };

        $('deleteBtn').onclick = async () => {
            if (!selectedId || !confirm('Delete this note permanently?')) return;
            try {
                await api(`/notes/${selectedId}`, { method: 'DELETE' });
                toast('Note deleted');
                clearForm();
            } catch (err) {
                toast(err.message, true);
            }
        };

        $('summaryBtn').onclick = async () => {
            if (!selectedId) return;
            const btn = $('summaryBtn');
            btn.disabled = true;
            const orig = btn.innerHTML;
            btn.innerHTML = '<span class="loading"></span> Generating';
            try {
                const data = await api(`/notes/${selectedId}/summary`, { method: 'POST' });
                $('summaryBox').style.display = 'block';
                $('summaryText').textContent = data.data.summary;
                $('statSummaries').textContent = '1+';
                toast('Summary ready');
            } catch (err) {
                toast(err.message, true);
            } finally {
                btn.disabled = false;
                btn.innerHTML = orig;
            }
        };

        $('searchBtn').onclick = async () => {
            const q = $('searchQuery').value.trim();
            if (q.length < 2) return toast('Enter at least 2 characters', true);
            const btn = $('searchBtn');
            btn.disabled = true;
            btn.innerHTML = '<span class="loading"></span>';
            const container = $('searchResults');
            container.style.display = 'block';
            container.innerHTML = '<h3>Searching…</h3>';
            try {
                const data = await api(`/notes/search?q=${encodeURIComponent(q)}`);
                container.innerHTML = '<h3>Results</h3>';
                if (!data.data?.length) {
                    container.innerHTML += '<p style="color:var(--text-secondary);font-size:0.88rem;padding:0.5rem 0;">No semantic matches found.</p>';
                    return;
                }
                data.data.forEach(row => {
                    const div = document.createElement('div');
                    div.className = 'search-hit';
                    div.innerHTML = `<span class="match">${(row.score * 100).toFixed(0)}% match</span>
                        <h4>${escapeHtml(row.note.title)}</h4>
                        <p>${escapeHtml(row.note.content.slice(0, 140))}${row.note.content.length > 140 ? '…' : ''}</p>`;
                    div.onclick = () => selectNote(row.note.id);
                    container.appendChild(div);
                });
            } catch (err) {
                toast(err.message, true);
                container.style.display = 'none';
            } finally {
                btn.disabled = false;
                btn.textContent = 'Search';
            }
        };

        $('searchQuery').addEventListener('keydown', (e) => {
            if (e.key === 'Enter') $('searchBtn').click();
        });

        const headerSearch = document.getElementById('headerSearch');
        if (headerSearch) {
            headerSearch.addEventListener('input', () => {
                const main = $('searchQuery');
                if (main) main.value = headerSearch.value;
            });
        }

        $('clearBtn').onclick = clearForm;
        $('newNoteBtn').onclick = clearForm;
        $('prevPage').onclick = () => currentPage > 1 && loadNotes(currentPage - 1).catch(e => toast(e.message, true));
        $('nextPage').onclick = () => currentPage < lastPage && loadNotes(currentPage + 1).catch(e => toast(e.message, true));

        function escapeHtml(s) {
            const d = document.createElement('div');
            d.textContent = s;
            return d.innerHTML;
        }

        function formatDate(iso) {
            if (!iso) return '';
            return new Date(iso).toLocaleDateString(undefined, { month: 'short', day: 'numeric', year: 'numeric' });
        }

        loadNotes().catch(err => toast(err.message, true));
    </script>
@endsection
