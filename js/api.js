// =====================================================
// API（PHP）を呼ぶための、べんりな関数をまとめたファイル
// 各ページで、このあとに <script src="...js/api.js"></script> を読み込み、
// その前に  window.API_BASE = '...';  でAPIフォルダの場所を指定してください。
// =====================================================

async function apiGet(path) {
    const res = await fetch(`${window.API_BASE}/${path}`);
    return handleApiResponse(res);
}

async function apiPost(path, body) {
    const res = await fetch(`${window.API_BASE}/${path}`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(body || {}),
    });
    return handleApiResponse(res);
}

async function apiPut(path, body) {
    const res = await fetch(`${window.API_BASE}/${path}`, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(body || {}),
    });
    return handleApiResponse(res);
}

async function apiDelete(path) {
    const res = await fetch(`${window.API_BASE}/${path}`, { method: 'DELETE' });
    return handleApiResponse(res);
}

async function handleApiResponse(res) {
    let data = {};
    try {
        data = await res.json();
    } catch (e) {
        // 本文がない場合（204など）はそのまま通す
    }
    if (!res.ok) {
        throw new Error(data.error || `エラーが起きました（コード: ${res.status}）`);
    }
    return data;
}

// 画面の上に、簡単なエラーメッセージを出すための共通関数
function showErrorBanner(containerEl, message) {
    containerEl.innerHTML = `
        <div class="bg-red-50 border border-red-200 text-red-700 text-sm rounded-xl p-3 mb-4">
            <i class="fa-solid fa-triangle-exclamation mr-1"></i>${message}
        </div>`;
}
