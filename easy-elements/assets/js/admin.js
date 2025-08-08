document.querySelectorAll('.easy-toggle-switch input[type="checkbox"]').forEach(function (checkbox) {
    checkbox.addEventListener('change', function () {
        const key = this.name.replace('easy_element_', '');
        const status = this.checked ? '1' : '0';

        fetch(easyElementsData.ajaxurl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams({
                action: 'easy_elements_toggle_widget',
                key: key,
                status: status,
                nonce: easyElementsData.nonce
            })
        })
        .then(res => res.json())
        .then(data => {
            if (!data.success) {
                console.error('Save failed:', data);
            }
        });
    });
});


document.getElementById("element-search").addEventListener("input", function() {
    const search = this.value.toLowerCase();
    const widgets = document.querySelectorAll(".easy-widget-row");
    widgets.forEach(function(widget) {
        const label = widget.textContent.toLowerCase();
        widget.style.display = label.includes(search) ? "table-cell" : "none";
    });
});