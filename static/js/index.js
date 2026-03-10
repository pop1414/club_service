let currentPage = 1;
let pageSize = 10;
let currentCategory = 0;
let currentKeyword = "";

function renderCategories() {
    const container = document.getElementById("categoryChips");
    container.innerHTML = "";
    CATEGORY_LIST.forEach(cat => {
        const btn = document.createElement("button");
        btn.className = "chip" + (cat.id === currentCategory ? " active" : "");
        btn.textContent = cat.name;
        btn.addEventListener("click", () => {
            currentCategory = cat.id;
            currentPage = 1;
            renderCategories();
            loadNews();
        });
        container.appendChild(btn);
    });
}

function renderNotices(list) {
    const container = document.getElementById("noticeList");
    container.innerHTML = "";
    if (!list || list.length === 0) {
        container.innerHTML = "<div class='notice-empty'>暂无通知</div>";
        return;
    }
    list.forEach(item => {
        const div = document.createElement("div");
        div.className = "list-item";
        div.innerHTML = `
            <div class="title">${item.title}</div>
            <div class="meta">${formatDate(item.publish_time)}${item.is_top == 1 ? " · 置顶" : ""}</div>
            <div class="muted">${item.content}</div>
        `;
        container.appendChild(div);
    });
}

function renderNews(list) {
    const container = document.getElementById("newsList");
    container.innerHTML = "";
    if (!list || list.length === 0) {
        container.innerHTML = "<div class='notice-empty'>暂无新闻</div>";
        return;
    }
    list.forEach(item => {
        const div = document.createElement("div");
        div.className = "list-item news-item";
        const cover = item.cover_img ? `<img class="news-cover" src="/club_service/${item.cover_img}" alt="">`
            : `<div class="news-cover"></div>`;
        div.innerHTML = `
            ${cover}
            <div>
                <div class="title">${item.title}</div>
                <div class="meta">${item.category_name || ""} · ${formatDate(item.create_time)} · 浏览 ${item.view_count}</div>
                <div>
                    <a href="/club_service/news_detail.php?id=${item.id}">查看详情</a>
                </div>
            </div>
        `;
        container.appendChild(div);
    });
}

function renderPagination(totalPages) {
    const container = document.getElementById("pagination");
    container.innerHTML = "";
    if (totalPages <= 1) return;

    const prev = document.createElement("button");
    prev.textContent = "上一页";
    prev.disabled = currentPage <= 1;
    prev.addEventListener("click", () => {
        if (currentPage > 1) {
            currentPage -= 1;
            loadNews();
        }
    });
    container.appendChild(prev);

    const start = Math.max(1, currentPage - 2);
    const end = Math.min(totalPages, currentPage + 2);
    for (let i = start; i <= end; i += 1) {
        const btn = document.createElement("button");
        btn.textContent = i;
        if (i === currentPage) btn.className = "active";
        btn.addEventListener("click", () => {
            currentPage = i;
            loadNews();
        });
        container.appendChild(btn);
    }

    const next = document.createElement("button");
    next.textContent = "下一页";
    next.disabled = currentPage >= totalPages;
    next.addEventListener("click", () => {
        if (currentPage < totalPages) {
            currentPage += 1;
            loadNews();
        }
    });
    container.appendChild(next);
}

function loadNotices() {
    apiGet("/api/notice/list.php", { limit: 6 }).then(res => {
        if (res.code === 200) {
            renderNotices(res.data.list || []);
        }
    });
}

function loadNews() {
    apiGet("/api/news/list.php", {
        page: currentPage,
        page_size: pageSize,
        category_id: currentCategory,
        keyword: currentKeyword
    }).then(res => {
        if (res.code === 200) {
            renderNews(res.data.list || []);
            renderPagination(res.data.total_pages || 0);
        }
    });
}

function bindSearch() {
    const input = document.getElementById("keywordInput");
    const btn = document.getElementById("searchBtn");
    btn.addEventListener("click", () => {
        currentKeyword = input.value.trim();
        currentPage = 1;
        loadNews();
    });
}

document.addEventListener("DOMContentLoaded", () => {
    renderCategories();
    bindSearch();
    loadNotices();
    loadNews();
});
