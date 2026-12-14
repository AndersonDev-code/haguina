
(function (window) {
    "use strict";

    async function sendPostToLaravel(content, imageDataUrl) {
        var form = new FormData();

        form.append("content", content);

        if (imageDataUrl) {
            var blob = await (await fetch(imageDataUrl)).blob();
            form.append("image", blob, "publication.jpg");
        }

        var csrfElement = document.querySelector('meta[name="csrf-token"]');

        if (!csrfElement) {
            throw new Error("Token CSRF introuvable.");
        }

        var response = await fetch("/posts", {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": csrfElement.content,
                "Accept": "application/json"
            },
            credentials: "same-origin",
            body: form
        });

        var data = await response.json().catch(function () {
            return {};
        });

        if (!response.ok) {
            throw new Error(data.message || "Erreur HTTP " + response.status);
        }

        return data;
    }

    window.HaguinaArtistApi = {
        sendPostToLaravel: sendPostToLaravel
    };

})(window);
