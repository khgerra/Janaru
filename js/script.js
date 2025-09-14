// Когда страница загрузилась
document.addEventListener("DOMContentLoaded", () => {
    const select = document.querySelector("select[name='client_code']");
    const button = document.querySelector("button[type='submit']");

    // Если клиент не выбран → не даём отправить форму
    button.addEventListener("click", (e) => {
        if (!select.value) {
            e.preventDefault();
            alert("Пожалуйста, выберите клиента!");
        }
    });

    // Красивый вывод выбранного клиента (например, снизу)
    select.addEventListener("change", () => {
        const infoBox = document.getElementById("client-info");
        infoBox.textContent = "Вы выбрали клиента: " + select.options[select.selectedIndex].text;
    });
});
