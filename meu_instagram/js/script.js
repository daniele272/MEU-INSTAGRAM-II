function publicarPost() {

    let texto = document.getElementById("postTexto").value;

    if (texto.trim() === "") {
        alert("Post vazio!");
        return;
    }

    let feed = document.getElementById("feed");

    let post = document.createElement("div");
    post.classList.add("card", "post");

    post.innerHTML = `
        <p>${texto}</p>
        <button class="icon-btn" onclick="curtir(this)">
            <i data-lucide="heart"></i>
        </button>
        <span class="likes">0 curtidas</span>
    `;

    feed.prepend(post);

    document.getElementById("postTexto").value = "";

    lucide.createIcons();
}

function curtir(btn) {

    let span = btn.nextElementSibling;

    let num = parseInt(span.innerText);

    num++;

    span.innerText = num + " curtidas";

    btn.innerHTML = `<i data-lucide="heart" style="color:red"></i>`;

    lucide.createIcons();
}