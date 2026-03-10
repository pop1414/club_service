const API_BASE = "/club_service";

function buildQuery(params) {
    const esc = encodeURIComponent;
    return Object.keys(params)
        .map(key => `${esc(key)}=${esc(params[key])}`)
        .join("&");
}

function apiGet(path, params = {}) {
    const query = Object.keys(params).length ? `?${buildQuery(params)}` : "";
    return fetch(`${API_BASE}${path}${query}`, {
        method: "GET",
        credentials: "include"
    }).then(res => res.json());
}

function apiPost(path, data = {}) {
    return fetch(`${API_BASE}${path}`, {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: buildQuery(data),
        credentials: "include"
    }).then(res => res.json());
}

function formatDate(value) {
    if (!value) return "";
    return value.replace("T", " ").slice(0, 19);
}

function bindLogout() {
    const btn = document.getElementById("logoutBtn");
    if (!btn) return;
    btn.addEventListener("click", () => {
        apiPost("/api/user/logout.php").then(res => {
            if (res.code === 200) {
                window.location.href = "/club_service/login.html";
            } else {
                alert(res.msg || "退出失败");
            }
        });
    });
}

const CATEGORY_LIST = [
    { id: 0, name: "全部" },
    { id: 1, name: "社团公告" },
    { id: 2, name: "活动通知" },
    { id: 3, name: "招新信息" },
    { id: 4, name: "行业动态" }
];
