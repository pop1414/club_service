let adminPage = 1;
let adminPageSize = 10;
let editingId = 0;

function fillCategorySelect() {
    const select = document.getElementById("categorySelect");
    if (!select) return;
    select.innerHTML = "";
    CATEGORY_LIST.filter(c => c.id !== 0).forEach(cat => {
        const opt = document.createElement("option");
        opt.value = cat.id;
        opt.textContent = cat.name;
        select.appendChild(opt);
    });
}

function resetForm() {
    editingId = 0;
    document.getElementById("formTitle").textContent = "新增新闻";
    document.getElementById("newsId").value = "";
    document.getElementById("titleInput").value = "";
    document.getElementById("contentInput").value = "";
    document.getElementById("coverInput").value = "";
    document.getElementById("categorySelect").value = "1";
}

function loadAdminList() {
    apiGet("/api/news/list.php", {
        page: adminPage,
        page_size: adminPageSize,
        category_id: 0
    }).then(res => {
        if (res.code !== 200) {
            alert(res.msg || "加载失败");
            return;
        }
        renderAdminTable(res.data.list || []);
        renderAdminPagination(res.data.total_pages || 0);
    });
}

function renderAdminTable(list) {
    const tbody = document.getElementById("newsTbody");
    tbody.innerHTML = "";
    list.forEach(item => {
        const tr = document.createElement("tr");
        tr.innerHTML = `
            <td>${item.id}</td>
            <td>${item.title}</td>
            <td>${item.category_name || ""}</td>
            <td>${formatDate(item.create_time)}</td>
            <td>${item.view_count}</td>
            <td>
                <div class="actions">
                    <button data-action="edit">编辑</button>
                    <button data-action="delete">删除</button>
                </div>
            </td>
        `;
        tr.querySelector('[data-action="edit"]').addEventListener("click", () => {
            editingId = item.id;
            document.getElementById("formTitle").textContent = `编辑新闻 ID: ${item.id}`;
            document.getElementById("newsId").value = item.id;
            document.getElementById("titleInput").value = item.title;
            document.getElementById("contentInput").value = "";
            document.getElementById("coverInput").value = item.cover_img || "";
            document.getElementById("categorySelect").value = item.category_id;
            window.scrollTo({ top: 0, behavior: "smooth" });
        });
        tr.querySelector('[data-action="delete"]').addEventListener("click", () => {
            if (!confirm(`确定删除新闻 ID ${item.id} 吗？`)) return;
            apiPost("/api/news/delete.php", { id: item.id }).then(r => {
                if (r.code === 200) {
                    loadAdminList();
                } else {
                    alert(r.msg || "删除失败");
                }
            });
        });
        tbody.appendChild(tr);
    });
}

function renderAdminPagination(totalPages) {
    const container = document.getElementById("adminPagination");
    container.innerHTML = "";
    if (totalPages <= 1) return;
    const prev = document.createElement("button");
    prev.textContent = "上一页";
    prev.disabled = adminPage <= 1;
    prev.addEventListener("click", () => {
        if (adminPage > 1) {
            adminPage -= 1;
            loadAdminList();
        }
    });
    container.appendChild(prev);

    for (let i = 1; i <= totalPages; i += 1) {
        const btn = document.createElement("button");
        btn.textContent = i;
        if (i === adminPage) btn.className = "primary";
        btn.addEventListener("click", () => {
            adminPage = i;
            loadAdminList();
        });
        container.appendChild(btn);
    }

    const next = document.createElement("button");
    next.textContent = "下一页";
    next.disabled = adminPage >= totalPages;
    next.addEventListener("click", () => {
        if (adminPage < totalPages) {
            adminPage += 1;
            loadAdminList();
        }
    });
    container.appendChild(next);
}

function bindAdminForm() {
    const form = document.getElementById("newsForm");
    const resetBtn = document.getElementById("resetBtn");
    form.addEventListener("submit", (e) => {
        e.preventDefault();
        const title = document.getElementById("titleInput").value.trim();
        const content = document.getElementById("contentInput").value.trim();
        const cover_img = document.getElementById("coverInput").value.trim();
        const category_id = document.getElementById("categorySelect").value;

        if (!title) {
            alert("标题不能为空");
            return;
        }

        if (editingId) {
            const payload = {
                id: editingId,
                title,
                cover_img,
                category_id
            };
            if (content) {
                payload.content = content;
            }
            apiPost("/api/news/edit.php", payload).then(res => {
                if (res.code === 200) {
                    alert("修改成功");
                    resetForm();
                    loadAdminList();
                } else {
                    alert(res.msg || "修改失败");
                }
            });
        } else {
            if (!content) {
                alert("内容不能为空");
                return;
            }
            apiPost("/api/news/add.php", {
                title,
                content,
                cover_img,
                category_id
            }).then(res => {
                if (res.code === 200) {
                    alert("新增成功");
                    resetForm();
                    loadAdminList();
                } else {
                    alert(res.msg || "新增失败");
                }
            });
        }
    });

    resetBtn.addEventListener("click", () => {
        resetForm();
    });
}

document.addEventListener("DOMContentLoaded", () => {
    fillCategorySelect();
    bindAdminForm();
    loadAdminList();
});
