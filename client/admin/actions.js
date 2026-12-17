"use strict";

const confirmation = document.querySelector("#delete-record");
if (confirmation) {
    const record = confirmation.querySelector('[name="id"]');
    const submit = confirmation.querySelector('[type="submit"]');
    document.querySelectorAll("[data-record-id]").forEach(button => {
        button.addEventListener("click", () => {
            const id = button.dataset.recordId;
            if (!/^[1-9][0-9]*$/.test(id) || confirmation.open) return;
            record.value = id;
            submit.disabled = false;
            confirmation.showModal();
        });
    });
    confirmation.querySelectorAll("[data-close-confirm]").forEach(button => {
        button.addEventListener("click", () => confirmation.close());
    });
    confirmation.addEventListener("close", () => {
        record.value = "";
        submit.disabled = true;
    });
}
