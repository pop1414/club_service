function bindVerifyCode() {
    const btn = document.getElementById("getCodeBtn");
    const codeBox = document.getElementById("verifyCodeBox");
    if (!btn || !codeBox) return;
    btn.addEventListener("click", () => {
        apiGet("/api/user/get_verify_code.php").then(res => {
            if (res.code === 200) {
                codeBox.textContent = res.data.verify_code;
            } else {
                codeBox.textContent = "--";
                alert(res.msg || "获取验证码失败");
            }
        });
    });
}

function bindRegister() {
    const form = document.getElementById("registerForm");
    if (!form) return;
    form.addEventListener("submit", (e) => {
        e.preventDefault();
        const username = form.username.value.trim();
        const password = form.password.value.trim();
        const phone = form.phone.value.trim();
        const verify_code = form.verify_code.value.trim();

        if (!/^[a-zA-Z0-9_]{3,20}$/.test(username)) {
            alert("用户名格式错误（3-20位字母/数字/下划线）");
            return;
        }
        if (password.length < 6) {
            alert("密码至少6位");
            return;
        }
        if (phone && !/^1\d{10}$/.test(phone)) {
            alert("手机号格式错误");
            return;
        }
        if (!/^\d{4}$/.test(verify_code)) {
            alert("验证码必须是4位数字");
            return;
        }

        apiPost("/api/user/register.php", {
            username,
            password,
            phone,
            verify_code
        }).then(res => {
            if (res.code === 200) {
                alert("注册成功，请登录");
                window.location.href = "/club_service/login.html";
            } else {
                alert(res.msg || "注册失败");
            }
        });
    });
}

function bindLogin() {
    const form = document.getElementById("loginForm");
    if (!form) return;
    form.addEventListener("submit", (e) => {
        e.preventDefault();
        const username = form.username.value.trim();
        const password = form.password.value.trim();
        const verify_code = form.verify_code.value.trim();

        if (!/^[a-zA-Z0-9_]{3,20}$/.test(username)) {
            alert("用户名格式错误（3-20位字母/数字/下划线）");
            return;
        }
        if (password.length < 6) {
            alert("密码至少6位");
            return;
        }
        if (!/^\d{4}$/.test(verify_code)) {
            alert("验证码必须是4位数字");
            return;
        }

        apiPost("/api/user/login.php", {
            username,
            password,
            verify_code
        }).then(res => {
            if (res.code === 200) {
                alert("登录成功");
                window.location.href = "/club_service/index.php";
            } else {
                alert(res.msg || "登录失败");
            }
        });
    });
}

document.addEventListener("DOMContentLoaded", () => {
    bindVerifyCode();
    bindRegister();
    bindLogin();
});
