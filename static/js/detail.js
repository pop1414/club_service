function getQueryParam(name) {
    const params = new URLSearchParams(window.location.search);
    return params.get(name);
}

function loadDetail() {
    const id = getQueryParam("id");
    if (!id) return;
    apiGet("/api/news/detail.php", { id }).then(res => {
        if (res.code !== 200) {
            alert(res.msg || "获取失败");
            return;
        }
        const data = res.data || {};
        document.getElementById("detailTitle").textContent = data.title || "";
        document.getElementById("detailMeta").textContent =
            `${data.category_name || ""} · ${formatDate(data.create_time)} · 浏览 ${data.view_count}`;
        const cover = document.getElementById("detailCover");
        if (data.cover_img) {
            cover.src = `/club_service/${data.cover_img}`;
            cover.style.display = "block";
        }
        document.getElementById("detailContent").textContent = data.content || "";
    });
}

document.addEventListener("DOMContentLoaded", loadDetail);
