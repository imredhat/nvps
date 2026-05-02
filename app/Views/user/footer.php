<script src="<?= base_url() ?>assets/js/jquery-3.6.0.min.js"></script>



<script src="<?= base_url() ?>assets/js/bootstrap.bundle.min.js"></script>

<script src="<?= base_url() ?>assets/js/sweetalert.js"></script>



<script src="<?= base_url() ?>assets/js/rangeslider.min.js"></script>

<script src="<?= base_url() ?>assets/js/custom/custom.js"></script>





<script>

    try {

        var resultEl = document.querySelector(".resultSet"),

            plusMinusWidgets = document.querySelectorAll(".add-to-cart-counter");

        for (var i = 0; i < plusMinusWidgets.length; i++) {

            plusMinusWidgets[i].querySelector(".minusBtn").addEventListener("click", clickHandler);

            plusMinusWidgets[i].querySelector(".plusBtn").addEventListener("click", clickHandler);

            // plusMinusWidgets[i].querySelector(".count").addEventListener("change", changeHandler);

        }



        function clickHandler(event) {

            event.preventDefault();

            var countEl = event.target.parentNode.querySelector(".count");

            if (event.target.className.match(/\bminusBtn\b/)) {

                countEl.value = Number(countEl.value) - 1;



            } else if (event.target.className.match(/\bplusBtn\b/)) {

                if (event.target.className.match(/\bpss\b/)) {

                    countEl.value = Number(countEl.value) + 1;



                } else {

                    countEl.value = Number(countEl.value) + 1;

                }

            }

            triggerEvent(countEl, "change");

        };



        function triggerEvent(el, type) {

            if ('createEvent' in document) {

                var e = document.createEvent('HTMLEvents');

                e.initEvent(type, false, true);

                el.dispatchEvent(e);

            } else {

                var e = document.createEventObject();

                e.eventType = type;

                el.fireEvent('on' + e.eventType, e);

            }

        }

    } catch {}

</script>





<script>

    // function copyLink(link) {

    //     navigator.clipboard.writeText(link).then(() => {

    //         alert("لینک کپی شد!");

    //     });

    // }



    function copyLink(textToCopy) {
  // ابتدا بررسی می‌کنیم که آیا Clipboard API در دسترس است یا نه
  if (navigator.clipboard && navigator.clipboard.writeText) {
    // اگر در دسترس بود، از روش مدرن استفاده می‌کنیم
    navigator.clipboard.writeText(textToCopy)
      .then(() => {
        alert('متن با موفقیت کپی شد!');
        console.log('Text copied to clipboard using Clipboard API');
      })
      .catch(err => {
        console.error('خطا در کپی با Clipboard API: ', err);
        // اگر با API مدرن خطا داد، به روش قدیمی‌تر fallback می‌کنیم
        fallbackCopyTextToClipboard(textToCopy);
      });
  } else {
    // اگر Clipboard API اصلاً در دسترس نبود، مستقیماً روش قدیمی‌تر را اجرا می‌کنیم
    fallbackCopyTextToClipboard(textToCopy);
  }
}

function fallbackCopyTextToClipboard(textToCopy) {
  // یک textarea موقت ایجاد می‌کنیم
  const textArea = document.createElement('textarea');
  textArea.value = textToCopy;

  // استایل‌دهی برای مخفی کردن آن
  textArea.style.position = 'fixed'; // برای اینکه از جریان صفحه خارج شود
  textArea.style.top = '0';
  textArea.style.left = '0';
  textArea.style.width = '2em';
  textArea.style.height = '2em';
  textArea.style.padding = '0';
  textArea.style.border = 'none';
  textArea.style.outline = 'none';
  textArea.style.boxShadow = 'none';
  textArea.style.background = 'transparent'; // شفاف

  // اضافه کردن به DOM
  document.body.appendChild(textArea);

  // انتخاب متن داخل textarea
  // برای iOS، نیاز به تمرکز روی عنصر است
  textArea.focus();
  textArea.select();

  try {
    // اجرای دستور کپی
    const successful = document.execCommand('copy');
    const msg = successful ? 'کپی با موفقیت انجام شد!' : 'کپی ناموفق بود.';
    alert(msg);
    console.log(successful ? 'Fallback: Text copied successfully' : 'Fallback: Copying text command was unsuccessful');
  } catch (err) {
    console.error('Fallback: خطای غیرمنتظره هنگام کپی: ', err);
    alert('متأسفانه کپی کردن متن با خطا مواجه شد.');
  }

  // حذف textarea از DOM
  document.body.removeChild(textArea);
}

// نحوه استفاده:
// فرض کنید می‌خواهید URL صفحه فعلی را کپی کنید
const currentUrl = window.location.href;


</script>



<script>

        $('#amount').on('input', function() {

        let value = this.value.replace(/[^0-9]/g, ''); // فقط اعداد رو نگه دار

        value = formatPrice(value);





        $(this).val(value); 

    });







    function formatPrice(price) {

        return parseInt(price).toLocaleString('fa-IR');

    }

</script>