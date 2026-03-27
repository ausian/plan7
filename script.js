(() => {
    const $button = $("#pushMe");
    const $grid = $("#content .grid");
    const $message = $("#content .example");

    const renderImages = (images) => {
        const markup = images
            .map((src) => `
                <div class="item">
                    <div class="div">
                        <img src="${src}" alt="Изображение">
                    </div>
                </div>
            `)
            .join("");

        $grid.append(markup);
    };

    const getImages = () => {
        const arr = {
            category: "gallery",
            limit: 3,
            filters: ["fresh", "popular"]
        };

        $button.prop("disabled", true);
        $message.text("Загрузка...");

        $.ajax({
            url: "get.php",
            method: "POST",
            dataType: "json",
            data: {
                get: 1,
                arr
            }
        })
            .done((response) => {
                if (!response?.success || !Array.isArray(response.imgs)) {
                    $message.text("Не удалось получить изображения.");
                    return;
                }

                renderImages(response.imgs);
                $message.text(`Добавлено изображений: ${response.imgs.length}`);
            })
            .fail(() => {
                $message.text("Ошибка запроса.");
            })
            .always(() => {
                $button.prop("disabled", false);
            });
    };

    $(() => {
        $button.on("click", getImages);
    });
})();
