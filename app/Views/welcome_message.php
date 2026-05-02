 
 <script>
 function preload_data(preloadedItems) {
                preloadedItems.forEach(item => {
                    let itemId = parseInt(item.item_id);
                    const itemType = item.type.toLowerCase();
                    let detailsSelector = '#item-details-' + itemId;

                    let checkboxSelector = '';

                    switch (itemType) {
                        case 'dayli':
                            // itemId = 400 + itemId;
                            detailsSelector = '#item-details-' + itemId;
                            checkboxSelector = 'input[name="dayli-checkbox-' + itemId + '"], .item-checkbox[data-id="' + itemId + '"]';
                            break;
                        case 'overhead':
                            // itemId = 200 + itemId;
                            detailsSelector = '#item-details-' + itemId;
                            checkboxSelector = 'input[name="over-head-checkbox-' + itemId + '"], .item-checkbox[data-id="' + itemId + '"]';
                            break;
                        case 'item':
                            checkboxSelector = 'input[name="item-checkbox-' + itemId + '"], .item-checkbox[data-id="' + itemId + '"]';
                            break;
                        default:
                            checkboxSelector = '';
                    }

                    console.log(checkboxSelector);

                    const checkbox = $(checkboxSelector);
                    const detailsDiv = $(detailsSelector);


                    if (checkbox.length && detailsDiv.length) {
                        checkbox.prop('checked', true);

                        detailsDiv.show();

                        if (item.quantity !== null && detailsDiv.find('.item-quantity').length)
                            detailsDiv.find('.item-quantity').val(item.quantity);

                        if (detailsDiv.find('.item-unit-price').length)
                            detailsDiv.find('.item-unit-price').val(item.unit_price.toLocaleString());

                        console.log(checkbox);
                        // فعال‌سازی رویداد تغییر برای محاسبه قیمت کل
                        // checkbox.prop('checked', true);
                        // checkbox.trigger('change');
                        // checkbox.prop('checked', !checkbox.prop('checked')); // یا true / false بسته به نیاز

                        // بعد رویداد change را تریگر کن
                        checkbox.trigger('change');



                    }
                });


                // پس از همه‌ی فعال‌سازی‌ها، کل مبلغ را محاسبه کن
                if (typeof calculateTotalPrice === 'function') {
                    updateTotalPrice();
                }
            }