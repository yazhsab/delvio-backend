// Privacy policy editor (currently disabled)
// Wrapped in DOMContentLoaded to ensure jQuery from Vite module is available
document.addEventListener('DOMContentLoaded', function() {
    // window.addEventListener('privacyPolicyChange', event => {
    //     if (typeof $ === 'undefined') return;
    //     var easyMDE = new EasyMDE({element: $('#privacyPolicyEditor')[0]});
    //     var currentVal = event.detail.value;
    //     easyMDE.value(currentVal);
    //     const input = document.querySelector('#privacyPolicy');
    //     easyMDE.codemirror.on("change", function(){
    //         input.dispatchEvent(new CustomEvent('input',{
    //             detail: easyMDE.value(),
    //             bubbles: true,
    //         }));
    //     });
    // })
});
