document.addEventListener('livewire:init', () => {

    Livewire.on("showSelect2", (params) => {
        const data = Array.isArray(params) ? params : [params];
        const selectorId = "" + data[0] + "";
        const selectorData = data[1];
        const selectorOnchange = "" + data[2] + "";

        $(selectorId).select2({
            theme: "classic",
            width: "style"
        });

        if (selectorData) {
            $(selectorId)
                .val(selectorData)
                .trigger("change");
        }

        $(selectorId).on("change", function(e) {
            var data = $(this).select2("val");
            Livewire.dispatch(selectorOnchange, { data: data });
        });
    });

});
