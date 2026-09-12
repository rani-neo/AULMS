// /AULMS/Admin_dashboard/js/admin.js

document.addEventListener("DOMContentLoaded", function () {

    /* ------------------------------------------------------------------
     * 1) SELECT ALL CHECKBOX  (view_book.php)
     * ------------------------------------------------------------------ */
    const checkAll = document.getElementById("checkAll");
    if (checkAll) {
        checkAll.addEventListener("change", function () {
            const checked = this.checked;
            document
                .querySelectorAll("input[name='book_select[]']")
                .forEach(cb => cb.checked = checked);
        });
    }

    /* ------------------------------------------------------------------
     * 2) CONFIRM DIALOGS  (Delete, Return, Edit, etc.)
     *    Usage in HTML:
     *    <a href="delete_book.php?id=3" data-confirm="Delete this book?">
     * ------------------------------------------------------------------ */
    document.querySelectorAll("[data-confirm]").forEach(el => {
        el.addEventListener("click", function (e) {
            const msg = el.getAttribute("data-confirm") || "Are you sure?";
            if (!window.confirm(msg)) {
                e.preventDefault();
            }
        });
    });

    /* ------------------------------------------------------------------
     * 3) OPTIONALLY: highlight rows on hover (nice UI)
     * ------------------------------------------------------------------ */
    document.querySelectorAll("table.table tbody tr").forEach(row => {
        row.addEventListener("mouseenter", () => row.classList.add("table-active"));
        row.addEventListener("mouseleave", () => row.classList.remove("table-active"));
    });

});
