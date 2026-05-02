// =====================================================
// داده‌های اصلی (از API بارگذاری می‌شود)
// =====================================================
let modulesData = [];
let aspectRatios = [];
let cabinetsData = [];
let processorsData = [];
let powerData = [];
let ReceiversData = [];
let controllersBrandData = [];


// =====================================================
// متغیرهای سراسری
// =====================================================
let selectedModule = null;
let selectedController = null;
let selectedCabinet = null;
let powerPerModule = null;
let currentEnv = 'indoor';
let mode = null;
let calcType = 'module';
let calculationResults = {
    module: null,
    screen: {
        width: 0,
        height: 0,
        area: 0,
        pixelWidth: 0,
        pixelHeight: 0,
        totalPixels: 0,
        totalInch: 0
    },
    modules: {
        horizontal: 0,
        vertical: 0,
        total: 0
    },
    power: {
        modulesPerPower: 4,
        totalPowerNeeded: 0,
        powerInLength: 0,
        powerInHeight: 0,
        powerInLength2: 0,
        recommendedPower: null
    },
    cards: {
        maxPixelsPerCard: 650000,
        requiredCards: 0,
        pixelsPerCard: 0,
        supportInLength: 1,
        supportInHeight: 1,
        cardsInLength: 0,
        cardsInHeight: 0,
        selectedReceiver: null,
        availableReceivers: null

    },
    processors: {
        suitable: [],
        recommended: null,
        selectedProcessor: null
    },
    finalOutput: {}
};

// =====================================================
// توابع بارگذاری از API
// =====================================================

/**
 * بارگذاری ماژول‌ها از API
 */
async function loadModulesFromApi() {
    try {
        const res = await fetch('/api/v1/prices/current', { credentials: 'same-origin' });
        if (!res.ok) throw new Error('Network response was not ok');
        const data = await res.json();
        const modules = data.data;
        modulesData = Array.isArray(modules) ? modules : [];
    } catch (err) {
        console.error('بارگذاری ماژول‌ها از API شکست خورد:', err);
        modulesData = [];
    } finally {
        try { displayModules(currentEnv); } catch (e) { console.error(e); }
    }
}
async function loadRatioFromApi() {
    try {
        const res = await fetch('/api/v1/ratios/', { credentials: 'same-origin' });
        if (!res.ok) throw new Error('Network response was not ok');
        const data = await res.json();
        const ratios = data.data;
        aspectRatios = Array.isArray(ratios) ? ratios : [];
    } catch (err) {
        console.error('بارگذاری نسبت‌ها از API شکست خورد:', err);
        aspectRatios = [];
    } finally {
        try { displayAspectRatios(); } catch (e) { console.error(e); }
    }
}
async function loadCabinetFromApi() {
    try {
        const res = await fetch('/api/v1/catalog/cabinet', { credentials: 'same-origin' });
        if (!res.ok) throw new Error('Network response was not ok');
        const data = await res.json();
        const cabinets = data.data;
        cabinetsData = Array.isArray(cabinets) ? cabinets : [];
    } catch (err) {
        console.error('بارگذاری کابینت‌ها از API شکست خورد:', err);
        cabinetsData = [];
    } finally {
        try { displayCabinets(); } catch (e) { console.error(e); }
    }
}
async function loadProcessorsFromApi() {
    try {
        const res = await fetch('/api/v1/catalog/processors', { credentials: 'same-origin' });
        if (!res.ok) throw new Error('Network response was not ok');
        const data = await res.json();
        const processors = data.data;
        processorsData = Array.isArray(processors) ? processors : [];
    } catch (err) {
        console.error('بارگذاری پردازنده‌ها از API شکست خورد:', err);
        processorsData = [];
    }
}
async function loadPowerFromApi() {
    try {
        const res = await fetch('/api/v1/catalog/powers', { credentials: 'same-origin' });
        if (!res.ok) throw new Error('Network response was not ok');
        const data = await res.json();
        const powers = data.data;
        powerData = Array.isArray(powers) ? powers : [];
    } catch (err) {
        console.error('بارگذاری پاورها از API شکست خورد:', err);
        powerData = [];
    }
}
async function loadControllersBrandsFromApi() {
    try {
        const res = await fetch('/api/v1/receivers/brands', { credentials: 'same-origin' });
        if (!res.ok) throw new Error('Network response was not ok');
        const data = await res.json();
        const brands = data;
        controllersBrandData = Array.isArray(brands) ? brands : [];
    } catch (err) {
        console.error('بارگذاری کنترلرها از API شکست خورد:', err);
        controllersBrandData = [];
    } finally {
        try { displayControllers(); } catch (e) { console.error(e); }
    }
}
async function loadReceiversFromApi() {
    try {
        const res = await fetch('/api/v1/receivers/getAll', { credentials: 'same-origin' });
        if (!res.ok) throw new Error('Network response was not ok');
        const data = await res.json();
        const Receivers = data.receivers;

        // console.log(Receivers);
        ReceiversData = Array.isArray(Receivers) ? Receivers : [];
    } catch (err) {
        console.error('بارگذاری کنترلرها از API شکست خورد:', err);
        ReceiversData = [];
    }
}


/**
 * محاسبه ابعاد پیشنهادی بر اساس نسبت تصویر
 */
function getSuggestedDimensions(currentValue, moduleSize, ratioWidth, ratioHeight, isWidth = true) {
    if (!currentValue || !moduleSize) return null;

    // تبدیل به میلی‌متر برای محاسبه
    const moduleSizeMM = moduleSize * 10;
    const currentValueMM = currentValue * 10;

    if (isWidth) {
        // اگر عرض داده شده، ارتفاع را پیشنهاد بده
        const suggestedHeightMM = Math.round(currentValueMM * ratioHeight / ratioWidth);
        // گرد کردن به نزدیکترین مضرب اندازه ماژول
        const roundedHeightMM = Math.round(suggestedHeightMM / moduleSizeMM) * moduleSizeMM;
        return Math.round(roundedHeightMM / 10); // بازگشت به سانتی‌متر
    } else {
        // اگر ارتفاع داده شده، عرض را پیشنهاد بده
        const suggestedWidthMM = Math.round(currentValueMM * ratioWidth / ratioHeight);
        const roundedWidthMM = Math.round(suggestedWidthMM / moduleSizeMM) * moduleSizeMM;
        return Math.round(roundedWidthMM / 10);
    }
}
function validateDimensions(inputValue, moduleSize, dimensionName, inputElementId) {
    if (!inputValue || !moduleSize) return true;

    const moduleSizeCM = moduleSize / 10; // تبدیل به سانتی‌متر

    if (inputValue < moduleSizeCM) {
        showWarning(`${dimensionName} وارد شده (${inputValue} cm) از اندازه یک ماژول (${moduleSizeCM} cm) کمتر است.`, inputElementId);
        return false;
    }

    // بررسی مضرب بودن
    const moduleCount = Math.ceil(inputValue / moduleSizeCM);
    const suggestedSize = Math.round(moduleCount * moduleSizeCM);

    // if (Math.abs(inputValue - suggestedSize) > 0.1) { // با تلورانس 0.1 سانتی‌متر
    //     showSuggestion(
    //         `${dimensionName} پیشنهادی: ${suggestedSize} cm (${moduleCount} ماژول)`,
    //         () => {
    //             document.getElementById(inputElementId).value = suggestedSize;
    //             updateCalculations();
    //         },
    //         inputElementId
    //     );
    // }

    return true;
}
function showWarning(message, targetElementId) {
    // حذف هشدارهای قبلی برای این المان
    const existingWarning = document.querySelector(`.warning-for-${targetElementId}`);
    if (existingWarning) existingWarning.remove();

    const warningDiv = document.createElement('div');
    warningDiv.className = `alert alert-warning alert-dismissible fade show mt-2 warning-for-${targetElementId}`;
    warningDiv.setAttribute('role', 'alert');
    warningDiv.innerHTML = `
        <i class="ri-alert-line"></i> ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    `;

    // اضافه کردن بعد از المان ورودی
    const inputElement = document.getElementById(targetElementId);
    if (inputElement && inputElement.parentNode) {
        inputElement.parentNode.insertBefore(warningDiv, inputElement.nextSibling);
    }
}
function showSuggestion(message, callback, targetElementId) {
    // حذف پیشنهادهای قبلی برای این المان
    const existingSuggestion = document.querySelector(`.suggestion-for-${targetElementId}`);
    if (existingSuggestion) existingSuggestion.remove();

    const suggestionDiv = document.createElement('div');
    suggestionDiv.className = `alert alert-info alert-dismissible fade show mt-2 suggestion-for-${targetElementId}`;
    suggestionDiv.setAttribute('role', 'alert');
    suggestionDiv.innerHTML = `
        <i class="ri-information-line"></i> ${message}
        <button type="button" class="btn btn-sm btn-primary ms-2 apply-suggestion-btn">اعمال</button>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    `;

    // اضافه کردن بعد از المان ورودی
    const inputElement = document.getElementById(targetElementId);
    if (inputElement && inputElement.parentNode) {
        inputElement.parentNode.insertBefore(suggestionDiv, inputElement.nextSibling);

        // اضافه کردن رویداد به دکمه اعمال
        suggestionDiv.querySelector('.apply-suggestion-btn').addEventListener('click', () => {
            callback();
            suggestionDiv.remove();
        });
    }
}

function displayAspectRatioSuggestions() {
    if (!selectedModule || !calculationResults.screen) return;

    const aspectRatioList = document.getElementById('aspectRatioList');
    if (!aspectRatioList) return;

    const currentWidth = calculationResults.screen.pixelWidth;
    const currentHeight = calculationResults.screen.pixelHeight;
    if (!currentWidth || !currentHeight) return;

    const currentRatio = currentWidth / currentHeight;
    const targetWidth = 16;
    const targetHeight = 9;
    const targetRatio = targetWidth / targetHeight;

    const badge = document.querySelector('.aspect-ratio-badge[data-width="16"][data-height="9"]');
    if (!badge) return;

    // حذف استایل‌های قبلی
    badge.classList.remove('bg-warning', 'text-dark', 'border', 'border-warning');
    badge.style.position = 'relative';
    badge.style.cursor = 'pointer';

    const diff = Math.abs(currentRatio - targetRatio) / targetRatio;
    const isMatching = diff < 0.02; // حدود 2 درصد = تقریبا دقیق

    // اگر نزدیک به 16:9 است
    if (isMatching) {
        badge.classList.add('bg-warning', 'text-dark', 'border', 'border-warning');
        badge.setAttribute('title', 'ابعاد فعلی بسیار نزدیک به 16:9 هستند');
    } else {
        // محاسبه ابعاد پیشنهادی 16:9
        const modulePixelsX = parseInt(selectedModule.pixels_x);
        const modulePixelsY = parseInt(selectedModule.pixels_y);

        let suggestedWidth = currentHeight * targetRatio;
        let suggestedHeight = currentHeight;

        if (suggestedWidth < currentWidth) {
            suggestedHeight = currentWidth / targetRatio;
            suggestedWidth = currentWidth;
        }

        // گرد به نزدیکترین مضرب پیکسل ماژول
        suggestedWidth = Math.round(suggestedWidth / modulePixelsX) * modulePixelsX;
        suggestedHeight = Math.round(suggestedHeight / modulePixelsY) * modulePixelsY;

        badge.setAttribute("title", `تبدیل به 16:9 → ${suggestedWidth}×${suggestedHeight} px`);

        badge.onclick = function (e) {
            e.stopPropagation();
            // applyAspectRatioSuggestion(targetWidth, targetHeight, suggestedWidth, suggestedHeight, false);
        };
        return;
    }

    // اگر دقیقاً 16:9 بود روی کلیک فقط پیام بدهد
    badge.onclick = function () {
        showSuccess("ابعاد فعلی دقیقاً یا بسیار نزدیک به نسبت 16:9 هستند");
    };
}


function applyAspectRatioSuggestion(ratioWidth, ratioHeight, suggestedWidth, suggestedHeight) {
    const moduleCalcType = document.querySelector('input[name="moduleCalcType"]:checked').value;

    if (moduleCalcType === 'pixel') {
        document.getElementById('pixelLength').value = suggestedWidth;
        document.getElementById('pixelWidth').value = suggestedHeight;
    } else if (moduleCalcType === 'area') {
        if (selectedModule) {
            const mmPerPixelX = selectedModule.module_width / selectedModule.pixels_x;
            const mmPerPixelY = selectedModule.module_height / selectedModule.pixels_y;

            const suggestedWidthMM = Math.round(suggestedWidth * mmPerPixelX);
            const suggestedHeightMM = Math.round(suggestedHeight * mmPerPixelY);

            document.getElementById('moduleLength').value = Math.round(suggestedWidthMM / 10);
            document.getElementById('moduleWidth').value = Math.round(suggestedHeightMM / 10);
        }
    }

    // updateCalculations();
    showSuccess("ابعاد به نزدیک‌ترین نسبت 16:9 تبدیل شدند");
}


/**
 * نمایش پیام موفقیت
 */
function showSuccess(message) {
    const successDiv = document.createElement('div');
    successDiv.className = 'alert alert-success alert-dismissible fade show mt-2';
    successDiv.setAttribute('role', 'alert');
    successDiv.innerHTML = `
        <i class="ri-check-line"></i> ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    `;

    const resultsDiv = document.getElementById('calculationResults');
    if (resultsDiv) {
        resultsDiv.insertBefore(successDiv, resultsDiv.firstChild);
        setTimeout(() => successDiv.remove(), 3000);
    }
}

/**
 * محاسبه تعداد پاور مورد نیاز
 */


function calculatePowerNeeds(totalModules, modulesPerPower) {
    const totalPowerNeeded = Math.ceil(totalModules / modulesPerPower);

    return {
        modulesPerPower,           // مثلاً: 4 (هر پاور برای 4 ماژول)
        totalPowerNeeded,          // مثلاً: 7 (نیاز به 7 پاور برای 25 ماژول)
        formula: `${totalModules} ماژول ÷ ${modulesPerPower} ماژول/پاور = ${totalPowerNeeded} پاور`
    };
}
function getModulesPerPower(module) {
    // اگر power_per_module در ماژول وجود داشته باشد، از آن استفاده کن
    if (module.power_per_module) {
        return parseInt(module.power_per_module);
    }

    // اگر وجود نداشت، از مقادیر پیش‌فرض استفاده کن
    console.warn('power_per_module برای این ماژول وجود ندارد، از مقدار پیش‌فرض استفاده می‌شود');

    const finePitchPixels = ['P0.9', 'P1.25', 'P1.53', 'P1.56', 'P1.667', 'P1.86', 'P1.875', 'P1.9'];

    if (module.environment === 'outdoor') {
        if (finePitchPixels.includes(module.pixel_pitch)) {
            return 4; // فاین پیچ اوت‌دور
        } else {
            return 4; // اوت‌دور معمولی
        }
    } else {
        // ایندور
        if (finePitchPixels.includes(module.pixel_pitch)) {
            return 4; // فاین پیچ ایندور
        } else if (module.pixel_pitch === 'P2' || module.pixel_pitch === 'P2.5' || module.pixel_pitch === 'P3') {
            return 6;
        } else if (module.pixel_pitch >= 'P4') {
            return 8;
        }
    }

    return 6; // مقدار پیش‌فرض
}
function updatePowerDisplay() {
    let powerSection = document.getElementById('powerSection');
    if (!powerSection) {
        powerSection = document.createElement('div');
        powerSection.id = 'powerSection';
        powerSection.className = 'row mt-4 p-3 bg-light rounded';

        const resultsDiv = document.getElementById('calculationResults');
        if (resultsDiv) {
            resultsDiv.appendChild(powerSection);
        }
    }

    const power = calculationResults.power;

    powerSection.innerHTML = `
        <div class="col-12">
            <h6 class="fw-bold mb-3">⚡ محاسبات پاور (پاور به ازای هر ماژول)</h6>
            <div class="alert alert-info">
                <small>${power.formula}</small>
                <br>
                <strong>هر پاور تغذیه‌کننده ${power.modulesPerPower} ماژول</strong>
            </div>
        </div>
        <div class="col-md-4">
            <div class="border p-2 rounded bg-white">
                <small class="text-muted">تعداد کل ماژول‌ها</small>
                <div class="fw-bold">${calculationResults.modules.total}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="border p-2 rounded bg-white">
                <small class="text-muted">تعداد پاور مورد نیاز</small>
                <div class="fw-bold text-success fs-5">${power.totalPowerNeeded}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="border p-2 rounded bg-white">
                <small class="text-muted">پاور در طول/ارتفاع</small>
                <div class="fw-bold">${power.powerInLength} × ${power.powerInHeight}</div>
                <div class="fw-bold">${power.powerInLength2} × 1</div>
            </div>
        </div>
    `;
}
/**
 * محاسبه پشتیبانی کارت‌ها
 */

function calculateCardSupport(module, totalPixels, modulesHorizontal, modulesVertical) {
    const maxPixelsPerCard = 650000;


    const totalPixelsForCards = (parseInt(module.pixels_x) * parseInt(module.pixels_y)) * (parseInt(modulesHorizontal) * parseInt(modulesVertical));


    const requiredCards = Math.ceil(totalPixelsForCards / maxPixelsPerCard);
    const pixelsPerCard = Math.ceil(totalPixels / requiredCards);

    // دریافت پشتیبانی کارت از ماژول (اگر در API باشد)
    const supportInLength = parseInt(module.card_support_in_lenght || 1);
    const supportInHeight = parseInt(module.card_support_in_height || 1);

    // محاسبه تعداد کارت در طول و ارتفاع
    const cardsInLength = Math.ceil(modulesHorizontal / supportInLength);
    const cardsInHeight = Math.ceil(modulesVertical / supportInHeight);

    return {
        maxPixelsPerCard,
        requiredCards,
        pixelsPerCard,
        supportInLength,
        supportInHeight,
        cardsInLength,
        cardsInHeight,
        totalCardsFromMatrix: cardsInLength * cardsInHeight
    };
}
function updateModuleCalculations() {
    if (!selectedModule) {
        // alert('لطفاً ابتدا یک ماژول انتخاب کنید');
        return null;
    }

    const moduleCalcType = document.querySelector('input[name="moduleCalcType"]:checked').value;

    console.log(moduleCalcType);

    const moduleWidth = parseInt(selectedModule.module_width);
    const moduleHeight = parseInt(selectedModule.module_height);
    const modulePixelsX = parseInt(selectedModule.pixels_x);
    const modulePixelsY = parseInt(selectedModule.pixels_y);

    const moduleWidthCM = moduleWidth / 10;
    const moduleHeightCM = moduleHeight / 10;

    let screenWidth, screenHeight, pixelWidth, pixelHeight, horizontalCount, verticalCount;
    let isValid = true;

    // اعتبارسنجی و محاسبه تعداد ماژول‌ها
    if (moduleCalcType === 'area') {
        let length = parseFloat(document.getElementById('moduleLength').value);
        let width = parseFloat(document.getElementById('moduleWidth').value);

        // اعتبارسنجی
        // if (!validateDimensions(length, moduleWidth, 'طول', 'moduleLength')) isValid = false;
        // if (!validateDimensions(width, moduleHeight, 'عرض', 'moduleWidth')) isValid = false;

        horizontalCount = Math.ceil(length / moduleWidthCM);
        verticalCount = Math.ceil(width / moduleHeightCM);

    } else if (moduleCalcType === 'pixel') {
        let pixelLength = parseInt(document.getElementById('pixelLength').value);
        let pixelWidthVal = parseInt(document.getElementById('pixelWidth').value);

        // اعتبارسنجی پیکسل
        // if (pixelLength < modulePixelsX) {
        //     showWarning(`طول پیکسل وارد شده (${pixelLength} px) از پیکسل یک ماژول (${modulePixelsX} px) کمتر است.`, 'pixelLength');
        //     isValid = false;
        // }
        // if (pixelWidthVal < modulePixelsY) {
        //     showWarning(`عرض پیکسل وارد شده (${pixelWidthVal} px) از پیکسل یک ماژول (${modulePixelsY} px) کمتر است.`, 'pixelWidth');
        // }
        isValid = true;

        horizontalCount = Math.ceil(pixelLength / modulePixelsX);
        verticalCount = Math.ceil(pixelWidthVal / modulePixelsY);

        // پیشنهاد پیکسل نزدیک
        // const suggestedPixelLength = horizontalCount * modulePixelsX;
        // const suggestedPixelWidth = verticalCount * modulePixelsY;

        // if (pixelLength !== suggestedPixelLength) {
        //     showSuggestion(
        //         `طول پیکسل پیشنهادی: ${suggestedPixelLength} px (${horizontalCount} ماژول)`,
        //         () => {
        //             document.getElementById('pixelLength').value = suggestedPixelLength;
        //             updateCalculations();
        //         },
        //         'pixelLength'
        //     );
        // }

        // if (pixelWidthVal !== suggestedPixelWidth) {
        //     showSuggestion(
        //         `عرض پیکسل پیشنهادی: ${suggestedPixelWidth} px (${verticalCount} ماژول)`,
        //         () => {
        //             document.getElementById('pixelWidth').value = suggestedPixelWidth;
        //             updateCalculations();
        //         },
        //         'pixelWidth'
        //     );
        // }

    } else { // count
        horizontalCount = parseInt(document.getElementById('horizontalCount').value);
        verticalCount = parseInt(document.getElementById('verticalCount').value);
    }

    // محاسبه ابعاد نهایی (به سانتی‌متر)
    screenWidth = horizontalCount * moduleWidthCM;
    screenHeight = verticalCount * moduleHeightCM;
    pixelWidth = horizontalCount * modulePixelsX;
    pixelHeight = verticalCount * modulePixelsY;

    const diagonalCm = Math.sqrt(Math.pow(screenWidth, 2) + Math.pow(screenHeight, 2));
    const totalInch = diagonalCm / 2.54;

    const totalPixels = pixelWidth * pixelHeight;
    const totalModules = horizontalCount * verticalCount;

    // ========== محاسبه پاور (پاور به ازای هر ماژول) ==========
    const modulesPerPower = selectedModule.power_per_module || 4;
    const powerCalc = calculatePowerNeeds(totalModules, modulesPerPower);

    const remainingModules = totalModules - (((Math.floor(horizontalCount / modulesPerPower)) * modulesPerPower) * verticalCount);

    const powerInLength = verticalCount
    const powerInLength2 = Math.ceil(remainingModules / modulesPerPower);
    const powerInHeight = (Math.floor(horizontalCount / modulesPerPower));
    // const powerInHeight = (Math.floor(horizontalCount / modulesPerPower)) + Math.floor(remainingModules/modulesPerPower) ;



    const fullBlocks = Math.floor(verticalCount / modulesPerPower);
    // const remainingModules = verticalCount % modulesPerPower;

    console.log("verticalCount / modulesPerPower : " + (Math.floor(remainingModules / modulesPerPower)));
    console.log("totalModules : " + totalModules);
    console.log("fullBlocks : " + fullBlocks);
    console.log("remainingModules : " + remainingModules);



    // محاسبه پشتیبانی کارت
    const cardCalc = calculateCardSupport(
        selectedModule,
        totalPixels,
        horizontalCount,
        verticalCount
    );

    // ذخیره نتایج
    calculationResults = {
        module: selectedModule,
        screen: {
            width: screenWidth,
            height: screenHeight,
            area: (screenWidth * screenHeight) / 10000, // متر مربع
            pixelWidth,
            pixelHeight,
            totalPixels,
            totalInch: Math.round(totalInch * 10) / 10,
            quality: getScreenQuality(pixelWidth, pixelHeight),
            aspectRatio: getAspectRatioText(pixelWidth, pixelHeight)
        },
        modules: {
            horizontal: horizontalCount,
            vertical: verticalCount,
            total: totalModules
        },
        power: {
            modulesPerPower: modulesPerPower,
            totalPowerNeeded: powerCalc.totalPowerNeeded,
            formula: powerCalc.formula,
            powerInLength: powerInLength,
            powerInLength2: powerInLength2,
            powerInHeight: powerInHeight,
            recommendedPower: null
        },
        cards: cardCalc,
        processors: {
            suitable: [],
            recommended: null,
        }
    };

    // نمایش نتایج
    displayCalculationResults();

    // نمایش پیشنهادات نسبت تصویر
    displayAspectRatioSuggestions();

    return calculationResults;
}
function updateCabinetCalculations() {
    if (!selectedCabinet && !selectedModule) {
        // alert('لطفاً ابتدا یک کابینت یا ماژول انتخاب کنید');
        return null;
    }

    let cabinetWidth, cabinetHeight, cabinetPixelsX, cabinetPixelsY;
    let cabinetModulesX, cabinetModulesY;

    if (selectedCabinet) {
        cabinetWidth = parseInt(selectedCabinet.width);
        cabinetHeight = parseInt(selectedCabinet.height);

        if (selectedModule) {
            const modulePixelsX = parseInt(selectedModule.pixels_x);
            const modulePixelsY = parseInt(selectedModule.pixels_y);
            const moduleWidth = parseInt(selectedModule.module_width);
            const moduleHeight = parseInt(selectedModule.module_height);

            cabinetModulesX = Math.round(cabinetWidth / moduleWidth);
            cabinetModulesY = Math.round(cabinetHeight / moduleHeight);
            cabinetPixelsX = cabinetModulesX * modulePixelsX;
            cabinetPixelsY = cabinetModulesY * modulePixelsY;
        } else {
            cabinetModulesX = 4;
            cabinetModulesY = 4;
            cabinetPixelsX = Math.round(cabinetWidth / 2);
            cabinetPixelsY = Math.round(cabinetHeight / 2);
        }
    } else {
        const moduleWidth = parseInt(selectedModule.module_width);
        const moduleHeight = parseInt(selectedModule.module_height);
        const modulePixelsX = parseInt(selectedModule.pixels_x);
        const modulePixelsY = parseInt(selectedModule.pixels_y);

        cabinetModulesX = 5;
        cabinetModulesY = 4;
        cabinetWidth = cabinetModulesX * moduleWidth;
        cabinetHeight = cabinetModulesY * moduleHeight;
        cabinetPixelsX = cabinetModulesX * modulePixelsX;
        cabinetPixelsY = cabinetModulesY * modulePixelsY;
    }

    document.getElementById('singleCabinetInfo').innerHTML = `
        مساحت: ${cabinetWidth / 10} * ${cabinetHeight / 10} cm | پیکسل: ${cabinetPixelsX} * ${cabinetPixelsY} | تعداد ماژول: ${cabinetModulesX} * ${cabinetModulesY}
    `;

    const cabinetCalcType = document.querySelector('input[name="cabinetCalcType"]:checked').value;
    let screenWidth, screenHeight, pixelWidth, pixelHeight, horizontalCount, verticalCount;

    if (cabinetCalcType === 'area') {
        let length = parseFloat(document.getElementById('cabinetLength').value) || 512;
        let width = parseFloat(document.getElementById('cabinetScreenWidth').value) || 256;

        horizontalCount = Math.ceil(length / (cabinetWidth / 10));
        verticalCount = Math.ceil(width / (cabinetHeight / 10));

    } else if (cabinetCalcType === 'pixel') {
        let pixelLength = parseInt(document.getElementById('cabinetPixelLength').value) || 2560;
        let pixelWidthVal = parseInt(document.getElementById('cabinetPixelWidth').value) || 1280;

        horizontalCount = Math.ceil(pixelLength / cabinetPixelsX);
        verticalCount = Math.ceil(pixelWidthVal / cabinetPixelsY);

    } else { // count
        horizontalCount = parseInt(document.getElementById('cabinetHorizontalCount').value) || 4;
        verticalCount = parseInt(document.getElementById('cabinetVerticalCount').value) || 4;
    }

    screenWidth = horizontalCount * (cabinetWidth / 10);
    screenHeight = verticalCount * (cabinetHeight / 10);
    pixelWidth = horizontalCount * cabinetPixelsX;
    pixelHeight = verticalCount * cabinetPixelsY;
    const totalPixels = pixelWidth * pixelHeight;
    const totalCabinets = horizontalCount * verticalCount;

    // محاسبه پاور (اگر ماژول انتخاب شده باشد)
    let powerCalc = null;
    if (selectedModule) {
        const totalModules = totalCabinets * cabinetModulesX * cabinetModulesY;
        powerCalc = calculatePowerNeeds(
            totalModules,
            selectedModule.environment,
            selectedModule.pixel_pitch
        );
    }

    // محاسبه پشتیبانی کارت
    const totalModuleCountHorizontal = horizontalCount * (cabinetModulesX || 1);
    const totalModuleCountVertical = verticalCount * (cabinetModulesY || 1);
    const cardCalc = calculateCardSupport(
        selectedModule || { card_support_in_lenght: 1, card_support_in_height: 1 },
        totalPixels,
        totalModuleCountHorizontal,
        totalModuleCountVertical
    );

    // ذخیره نتایج
    calculationResults = {
        module: selectedModule,
        cabinet: selectedCabinet,
        screen: {
            width: screenWidth,
            height: screenHeight,
            area: (screenWidth * screenHeight) / 10000,
            pixelWidth,
            pixelHeight,
            totalPixels,
            quality: getScreenQuality(pixelWidth, pixelHeight),
            aspectRatio: getAspectRatioText(pixelWidth, pixelHeight)
        },
        cabinets: {
            horizontal: horizontalCount,
            vertical: verticalCount,
            total: totalCabinets,
            perCabinet: {
                width: cabinetWidth / 10,
                height: cabinetHeight / 10,
                pixelsX: cabinetPixelsX,
                pixelsY: cabinetPixelsY,
                modulesX: cabinetModulesX,
                modulesY: cabinetModulesY
            }
        },
        power: powerCalc,
        cards: cardCalc,
        processors: {
            suitable: [],
            recommended: null
        }
    };

    // نمایش نتایج
    displayCalculationResults();

    return calculationResults;
}


function calculatePowerMatrix(verticalCount, modulesPerPower, horizontalCount) {
    const powerMatrix = [];
    let currentPowerId = 1;

    // محاسبه تعداد بلوک‌های کامل در هر ستون
    const fullBlocks = Math.floor(verticalCount / modulesPerPower);
    const remainingModules = verticalCount % modulesPerPower;

    // ایجاد ردیف‌های پاور برای بلوک‌های کامل
    for (let block = 0; block < fullBlocks; block++) {
        const row = [];
        for (let col = 0; col < horizontalCount; col++) {
            row.push(currentPowerId);
        }
        powerMatrix.push(row);
        currentPowerId++;
    }

    // مدیریت ماژول‌های باقیمانده (در صورت وجود)
    if (remainingModules > 0) {
        // محاسبه تعداد ستون‌هایی که هر پاور ترکیبی باید پوشش دهد
        // مثلاً اگر 8 ستون و 3 ماژول باقیمانده داریم، هر پاور ترکیبی 8/3 -> تقریبا 2.66 ستون را پوشش می‌دهد
        // که با گرد کردن به بالا یعنی 3 ستون. اما در مثال شما 2 ستون 17، 2 ستون 18 ...
        // این یعنی تعداد ستون ها تقسیم بر تعداد ماژول های باقیمانده، تعداد گروه ها را می دهد
        // و تعداد کل ستون ها تقسیم بر تعداد گروه ها، اندازه هر گروه را می دهد
        const numRemainingPowers = horizontalCount / 2; // فرض می کنیم هر پاور ترکیبی 2 ستون را پوشش میدهد
        const powerGroupSize = horizontalCount / numRemainingPowers; // اندازه هر گروه (مثلا 8/4 = 2)


        const remainingRow = [];
        for (let col = 0; col < horizontalCount; col++) {
            // تعیین اینکه هر ستون در کدام پاور ترکیبی قرار می‌گیرد
            const groupIndex = Math.floor(col / powerGroupSize);
            remainingRow.push(currentPowerId + groupIndex);
        }
        powerMatrix.push(remainingRow);
        currentPowerId += numRemainingPowers; // افزایش شناسه پاور برای پاورهای بعدی
    }

    // تابع کمکی برای نمایش ماتریس به صورت نهایی با p1, p2...
    function formatFinalMatrix(matrix, totalPowerCount, remModules, remPowersCount) {
        let finalResult = "";
        const numFullBlocks = Math.floor(verticalCount / modulesPerPower);

        // نمایش ردیف‌های پاورهای کامل
        for (let block = 0; block < numFullBlocks; block++) {
            let rowString = "";
            for (let col = 0; col < horizontalCount; col++) {
                rowString += `p${matrix[block][col]}${col < horizontalCount - 1 ? ', ' : ''}`;
            }
            finalResult += `${rowString} (برای ماژول‌های ${block * modulesPerPower + 1} تا ${(block + 1) * modulesPerPower})\n`;
        }

        // نمایش ردیف پاورهای ترکیبی
        if (remModules > 0) {
            let remainingRowString = "";
            const powerGroupSize = horizontalCount / remPowersCount; // اندازه هر گروه
            for (let col = 0; col < horizontalCount; col++) {
                const groupIndex = Math.floor(col / powerGroupSize);
                const combinedPowerId = totalPowerCount - remPowersCount + groupIndex; // محاسبه شناسه پاور ترکیبی
                remainingRowString += `p${combinedPowerId}${col < horizontalCount - 1 ? ', ' : ''}`;
            }
            finalResult += `${remainingRowString} (برای ماژول‌های ${verticalCount - remModules + 1} تا ${verticalCount})\n`;
        }
        return finalResult;
    }


    const totalPowerCount = currentPowerId - 1; // تعداد کل پاورهای استفاده شده
    const remPowersCount = remainingModules > 0 ? horizontalCount / 2 : 0; // در مثال شما 8 ستون / 2 = 4 پاور ترکیبی

    console.log("--- ماتریس نهایی با نمایش p1, p2... ---");
    console.log(formatFinalMatrix(powerMatrix, totalPowerCount, remainingModules, remPowersCount));

    console.log(`\nتعداد کل پاورها: ${totalPowerCount}`);

    return { matrix: powerMatrix, totalPowerCount: totalPowerCount };
}



/**
 * نمایش نتایج محاسبات (نسخه اصلاح شده با سانتی‌متر)
 */


function displayCalculationResults() {
    // نمایش نتایج پایه
    // document.getElementById('resultArea').innerText = calculationResults.screen.area ? `${calculationResults.screen.area.toFixed(2)} m²` : '-';
    // //document.getElementById('finalTotalPixel').innerText = calculationResults.screen.totalPixels ?calculationResults.screen.totalPixels.toLocaleString() : '-';
    // document.getElementById('resultInch').innerText = `${calculationResults.screen.totalInch}  Inch`;
    // document.getElementById('resultPixel').innerText = `${calculationResults.screen.pixelWidth} * ${calculationResults.screen.pixelHeight} px`;
    // document.getElementById('resultCount').innerText = `${calculationResults.modules.horizontal} * ${calculationResults.modules.vertical} (مجموع: ${calculationResults.modules.total} ماژول)`;
    // document.getElementById('resultQuality').innerText = calculationResults.screen.quality;

    // // نمایش اطلاعات کیفیت و نسبت ابعاد
    // document.getElementById('resultQuality').innerText = calculationResults.screen.quality;

    // ایجاد یا به‌روزرسانی بخش کارت‌ها
    updateCardSupportDisplay();

    // ایجاد یا به‌روزرسانی بخش پاور
    updatePowerDisplay();
}
function updateCardSupportDisplay() {
    let cardSection = document.getElementById('cardSupportSection');
    if (!cardSection) {
        cardSection = document.createElement('div');
        cardSection.id = 'cardSupportSection';
        cardSection.className = 'row mt-4 p-3 bg-light rounded';

        const resultsDiv = document.getElementById('calculationResults');
        if (resultsDiv) {
            resultsDiv.appendChild(cardSection);
        }
    }

    cardSection.innerHTML = `
        <div class="col-12">
            <h6 class="fw-bold mb-3">📊 پشتیبانی کارت‌ها (حداکثر ${calculationResults.cards.maxPixelsPerCard.toLocaleString()} پیکسل هر پورت)</h6>
        </div>
        <div class="col-md-3">
            <div class="border p-2 rounded bg-white">
                <small class="text-muted">پیکسل کل</small>
                <div class="fw-bold">${calculationResults.screen.totalPixels.toLocaleString()}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="border p-2 rounded bg-white">
                <small class="text-muted">پورت شبکه</small>
                <div class="fw-bold text-primary">${calculationResults.cards.requiredCards}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="border p-2 rounded bg-white">
                <small class="text-muted">پیکسل هر کارت</small>
                <div class="fw-bold">${calculationResults.cards.pixelsPerCard.toLocaleString()}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="border p-2 rounded bg-white">
                <small class="text-muted">آرایش کارت‌ها (طول×ارتفاع)</small>
                <div class="fw-bold">${calculationResults.cards.cardsInLength} × ${calculationResults.cards.cardsInHeight}</div>
            </div>
        </div>
    `;
}



/**
 * پیدا کردن پردازنده‌های مناسب
 */
function findSuitableProcessors() {
    if (!processorsData.length || !calculationResults.screen) {
        return [];
    }

    const totalPixels = calculationResults.screen.totalPixels;
    const requiredCards = calculationResults.cards?.requiredCards || 1;
    const brand = selectedController ? selectedController.name || selectedController.brand : null;

    // console.log('🔍 جستجوی پردازنده مناسب:');
    // console.log(`📊 پیکسل کل: ${totalPixels.toLocaleString()}`);
    // console.log(`🃏 پورت شبکه: ${requiredCards}`);
    // console.log(`🏷️ برند انتخاب شده: ${brand || 'همه برندها'}`);

    // فیلتر اولیه: ظرفیت پیکسل و وضعیت فعال
    let suitable = processorsData.filter(p =>
        p.max_pixels >= totalPixels &&
        p.is_active == 1
    );

    // console.log(suitable);

    // console.log(`📋 پس از فیلتر ظرفیت پیکسل: ${suitable.length} پردازنده`);

    // فیلتر بر اساس برند اگر انتخاب شده باشد
    if (brand) {
        suitable = suitable.filter(p => {
            // مقایسه برند (case-insensitive)
            return p.brand && p.brand.toLowerCase() === brand.toLowerCase();
        });
        // console.log(`📋 پس از فیلتر برند ${brand}: ${suitable.length} پردازنده`);
    }

    // فیلتر بر اساس تعداد پورت شبکه (باید >= تعداد کارت‌ها باشد)
    suitable = suitable.filter(p => {
        const ports = parseInt(p.network_ports) || 0;
        return ports >= requiredCards;
    });

    // console.log(`📋 پس از فیلتر پورت شبکه (>=${requiredCards}): ${suitable.length} پردازنده`);

    // مرتب‌سازی بر اساس نزدیکترین ظرفیت پیکسل
    suitable.sort((a, b) => {
        // اولویت با نزدیکترین ظرفیت پیکسل
        const pixelDiffA = a.max_pixels - totalPixels;
        const pixelDiffB = b.max_pixels - totalPixels;

        if (pixelDiffA !== pixelDiffB) {
            return pixelDiffA - pixelDiffB;
        }

        // اگر ظرفیت پیکسل برابر بود، بر اساس تعداد پورت شبکه (بیشتر بهتر)
        return (b.network_ports || 0) - (a.network_ports || 0);
    });

    // پردازنده‌هایی که دقیقاً با تعداد کارت‌ها مطابقت دارند (اولویت بالاتر)
    const exactMatch = suitable.filter(p => parseInt(p.network_ports) === requiredCards);

    // پردازنده‌هایی که پورت بیشتری دارند
    const morePorts = suitable.filter(p => parseInt(p.network_ports) > requiredCards);

    // ذخیره در calculationResults
    calculationResults.processors = {
        suitable: suitable,
        recommended: suitable[0] || null,
        exactMatches: exactMatch,
        morePorts: morePorts,
        requiredCards: requiredCards,
        stats: {
            total: suitable.length,
            exact: exactMatch.length,
            more: morePorts.length
        }
    };

    // نمایش اطلاعات در کنسول
    // console.log('✅ پردازنده‌های مناسب:', suitable);
    // if (exactMatch.length > 0) {
    //     console.log(`🎯 تطابق دقیق (${exactMatch.length} پردازنده):`, exactMatch);
    // }
    // if (morePorts.length > 0) {
    //     console.log(`🔌 پورت بیشتر (${morePorts.length} پردازنده):`, morePorts);
    // }

    return suitable;
}
function findSuitableBoxPlayers() {
    if (!processorsData.length || !calculationResults.screen) {
        console.warn("⚠️ داده‌ها ناقص است. ابتدا محاسبات صفحه انجام شود.");
        return [];
    }

    const totalPixels = calculationResults.screen.totalPixels;
    const requiredCards = calculationResults.cards?.requiredCards || 1;
    const brand = selectedController ? selectedController.name || selectedController.brand : null;

    console.log('📦 جستجوی پلیرهای باکس مناسب:');
    console.log(`📊 پیکسل کل: ${totalPixels.toLocaleString()}`);
    console.log(`🃏 پورت شبکه: ${requiredCards}`);
    console.log(`🏷️ برند انتخاب شده: ${brand || 'همه برندها'}`);

    // فیلتر اولیه: فقط نوع box_player + فعال و ظرفیت ≥ پیکسل کل
    let suitable = processorsData.filter(p =>
        p.type === "box_player" &&
        p.is_active == 1 &&
        parseInt(p.max_pixels) >= totalPixels
    );

    console.log(`📋 پلیرهای باکس فعال با ظرفیت کافی: ${suitable.length} عدد`);

    // فیلتر برند (در صورت انتخاب)
    if (brand) {
        suitable = suitable.filter(p =>
            p.brand && p.brand.toLowerCase() === brand.toLowerCase()
        );
        console.log(`📋 بعد از فیلتر برند ${brand}: ${suitable.length} عدد`);
    }

    // فیلتر بر اساس تعداد پورت شبکه لازم
    suitable = suitable.filter(p => (parseInt(p.network_ports) || 0) >= requiredCards);
    console.log(`📋 بعد از فیلتر پورت شبکه (>=${requiredCards}): ${suitable.length} عدد`);

    // فیلتر حذف HDMI
    suitable = suitable.filter(p => {
        const inputs = p.input_interfaces ? p.input_interfaces.toLowerCase() : '';
        const hasHdmi = inputs.includes('hdmi');
        // نگه داریم فقط کسانی که HDMI ندارند
        return !hasHdmi;
    });

    console.log(`🚫 بعد از حذف پلیرهایی با ورودی HDMI: ${suitable.length} عدد باقیمانده`);

    // مرتب‌سازی بر اساس ظرفیت (کمترین اختلاف با totalPixels)
    suitable.sort((a, b) => {
        const diffA = parseInt(a.max_pixels) - totalPixels;
        const diffB = parseInt(b.max_pixels) - totalPixels;
        if (diffA !== diffB) return diffA - diffB;
        return (parseInt(b.network_ports) || 0) - (parseInt(a.network_ports) || 0);
    });

    // تفکیک تطابق دقیق و بیشتر پورت
    const exactMatch = suitable.filter(p => parseInt(p.network_ports) === requiredCards);
    const morePorts = suitable.filter(p => parseInt(p.network_ports) > requiredCards);

    // ذخیره در calculationResults با ساختار مشابه قبلی
    calculationResults.processors = {
        suitable: suitable,
        recommended: suitable[0] || null,
        exactMatches: exactMatch,
        morePorts: morePorts,
        requiredCards: requiredCards,
        stats: {
            total: suitable.length,
            exact: exactMatch.length
        }
    };

    console.log('✅ پلیرهای باکس مناسب (بدون HDMI):', suitable);
    if (exactMatch.length > 0) console.log(`🎯 تطابق دقیق: ${exactMatch.length}`);
    if (morePorts.length > 0) console.log(`🔌 پورت بیشتر: ${morePorts.length}`);

    return suitable;
}
function removeBoxPlayersWithHdmi() {
    if (!calculationResults || !calculationResults.processors) {
        console.warn("⚠️ calculationResults.processors تعریف نشده است.");
        return;
    }

    const processors = calculationResults.processors;

    if (!Array.isArray(processors.suitable)) {
        console.warn("⚠️ فیلد suitable در ساختار processors یافت نشد یا آرایه نیست.");
        return;
    }

    console.log("🧩 در حال حذف box_player های دارای HDMI از لیست پردازنده‌های موجود...");

    // ---------- فیلتر اصلی ----------
    const filtered = processors.suitable.filter(p => {
        if (p.type === "box_player") {
            return p.input_interfaces === undefined || p.input_interfaces == null || p.input_interfaces.trim() === "";
        }
        return true;
    });


    // ---------- بروزرسانی ساختار ----------
    processors.suitable = filtered;
    processors.recommended = filtered[0] || null;
    processors.selectReceivers = filtered[0] || null;

    processors.exactMatches = filtered.filter(p =>
        parseInt(p.network_ports) === processors.requiredCards
    );

    processors.morePorts = filtered.filter(p =>
        parseInt(p.network_ports) > processors.requiredCards
    );

    if (processors.stats) {
        processors.stats.total = filtered.length;
        processors.stats.exact = processors.exactMatches.length;
        processors.stats.more = processors.morePorts.length;
    }
    calculationResults.processors = processors;

    console.log(`✅ فیلتر به‌پایان رسید. ${processors} پردازنده در لیست باقی ماند.`);

    return filtered;
}
function applyHdmiFilterToProcessors() {
    const procData = calculationResults.processors;
    

    if (!procData || !procData.suitable) {
        console.warn("⚠️ داده‌ای در calculationResults.processors برای فیلتر یافت نشد.");
        return;
    }

    console.log("🔍 در حال فیلتر ثانویه: حذف Box Playerهای بدون HDMI...");

    // ۱. فیلتر کردن لیست اصلی (suitable)
    // منطق: اگر نوع دستگاه box_player است، باید حتما HDMI داشته باشد. در غیر این صورت حذف شود.
    procData.suitable = procData.suitable.filter(p => {
        if (p.type === 'box_player') {
            const interfaces = p.input_interfaces ? p.input_interfaces.toLowerCase() : '';
            return interfaces.includes('hdmi');
        }
        return true; // سایر تایپ‌ها (مثل سندر کارت‌های معمولی) بدون تغییر باقی می‌مانند
    });

    // ۲. به‌روزرسانی سایر فیلدها بر اساس لیست فیلتر شده جدید
    procData.recommended = procData.suitable.length > 0 ? procData.suitable[0] : null;

    procData.exactMatches = procData.suitable.filter(p =>
        parseInt(p.network_ports) === procData.requiredCards
    );

    procData.morePorts = procData.suitable.filter(p =>
        parseInt(p.network_ports) > procData.requiredCards
    );

    // ۳. به‌روزرسانی آمار (stats)
    if (procData.stats) {
        procData.stats.total = procData.suitable.length;
        procData.stats.exact = procData.exactMatches.length;
        procData.stats.more = procData.morePorts.length;
    }

    calculationResults.processors = procData;

    console.log("✅ فیلتر اعمال شد. تعداد پردازنده‌های باقی‌مانده:", calculationResults.processors);

    return procData.suitable;
}


/**
 * به‌روزرسانی بخش نمایش پردازنده‌ها در HTML
 */
function updateProcessorDisplay() {
    const processors = calculationResults.processors;
    if (!processors) return;

    const processorSection = document.getElementById('final-processor-section');
    if (!processorSection) return;

    // پاک کردن محتوای قبلی
    const processorsList = document.getElementById('processorsList');
    const noProcessorMessage = document.getElementById('noProcessorMessage');

    if (!processorsList || !noProcessorMessage) return;

    if (processors.suitable && processors.suitable.length > 0) {
        processorSection.style.display = 'block';
        noProcessorMessage.style.display = 'none';

        processorsList.innerHTML = '';

        // نمایش آمار
        const statsHtml = `
            <div class="col-12 mb-3">
                <div class="alert alert-info">
                    <small>
                        <i class="ri-information-line"></i>
                        پورت شبکه: <strong>${processors.requiredCards}</strong> |
                        تطابق دقیق: <strong>${processors.stats.exact}</strong> |
                        پورت بیشتر: <strong>${processors.stats.more}</strong>
                    </small>
                </div>
            </div>
        `;
        processorsList.innerHTML = statsHtml;

        // نمایش پردازنده‌های با تطابق دقیق (اولویت)
        if (processors.exactMatches.length > 0) {
            processors.exactMatches.slice(0, 2).forEach((p, index) => {
                const col = document.createElement('div');
                col.className = 'col-md-6 mb-3';
                col.innerHTML = `
                    <div class="border border-success p-3 rounded bg-white h-100">
                        <span class="badge bg-success mb-2">🎯 تطابق دقیق</span>
                        <strong class="d-block">${p.brand} ${p.model}</strong>
                        <small class="text-muted d-block mt-2">
                            <i class="ri-checkbox-circle-line text-success"></i>
                            ظرفیت: ${p.max_pixels.toLocaleString()} پیکسل
                        </small>
                        <small class="text-muted d-block">
                            <i class="ri-ethernet-line"></i>
                            پورت شبکه: ${p.network_ports} پورت (مطابق با ${processors.requiredCards} کارت)
                        </small>
                        ${index === 0 ? '<span class="badge bg-warning mt-2">پیشنهاد ویژه</span>' : ''}
                    </div>
                `;
                processorsList.appendChild(col);
            });
        }

        // نمایش پردازنده‌های با پورت بیشتر
        if (processors.morePorts.length > 0) {
            processors.morePorts.slice(0, 2).forEach((p, index) => {
                const col = document.createElement('div');
                col.className = 'col-md-6 mb-3';
                col.innerHTML = `
                    <div class="border border-info p-3 rounded bg-white h-100">
                        <span class="badge bg-info mb-2">🔌 پورت اضافه</span>
                        <strong class="d-block">${p.brand} ${p.model}</strong>
                        <small class="text-muted d-block mt-2">
                            <i class="ri-checkbox-circle-line text-success"></i>
                            ظرفیت: ${p.max_pixels.toLocaleString()} پیکسل
                        </small>
                        <small class="text-muted d-block">
                            <i class="ri-ethernet-line"></i>
                            پورت شبکه: ${p.network_ports} پورت (${p.network_ports - processors.requiredCards} پورت اضافه)
                        </small>
                    </div>
                `;
                processorsList.appendChild(col);
            });
        }

    } else {
        processorSection.style.display = 'block';
        noProcessorMessage.style.display = 'block';
        processorsList.innerHTML = '';

        // نمایش پیام خطای مناسب
        let errorMessage = 'هیچ پردازنده مناسبی برای این پروژه یافت نشد.';

        if (processors.suitable && processors.suitable.length === 0) {
            if (selectedController) {
                errorMessage += ` برای برند ${selectedController.name}`;
            }

            // بررسی دلیل عدم وجود پردازنده
            const pixelsOk = processorsData.filter(p => p.max_pixels >= calculationResults.screen.totalPixels).length;
            if (pixelsOk > 0) {
                errorMessage += `<br><small class="text-muted">${pixelsOk} پردازنده با ظرفیت پیکسل مناسب وجود دارد اما تعداد پورت شبکه کافی نیست (نیاز به ${processors.requiredCards} پورت).</small>`;
            }
        }

        noProcessorMessage.innerHTML = errorMessage;
    }
}

// =====================================================
// به‌روزرسانی مرحله نهایی (گزارش کامل)
// =====================================================

function updateFinalStep(calculationResults) {
    const productType = document.querySelector('input[name="productType"]:checked').value;

    // پیدا کردن پردازنده‌های مناسب
    const suitableProcessors = findSuitableProcessors(calculationResults);

    if (mode == "online") {
        suitableProcessors = applyHdmiFilterToProcessors(calculationResults);
    }
    // offline
    if (mode == "offline") {
        suitableProcessors = removeBoxPlayersWithHdmi(calculationResults);
    }

    if (mode == "both") {
        suitableProcessors = findSuitableProcessors();
    }

    // ========== اطلاعات پایه ==========
    if (productType === 'module' && selectedModule) {
        document.getElementById('finalModuleCode').innerText = selectedModule.module_code || '-';
        document.getElementById('finalModuleName').innerText = selectedModule.name || '-';
        document.getElementById('finalPixelPitch').innerText = selectedModule.pixel_pitch || '-';
        document.getElementById('finalPower').innerText = selectedModule.power_consumption ? `${selectedModule.power_consumption} W` : '-';
        document.getElementById('finalBrightness').innerText = selectedModule.brightness ? `${selectedModule.brightness} nits` : '-';

    } else if (productType === 'cabinet' && selectedCabinet) {
        document.getElementById('finalModuleCode').innerText = selectedCabinet.cabinet_code || '-';
        document.getElementById('finalModuleName').innerText = selectedCabinet.name || '-';
        document.getElementById('finalPixelPitch').innerText = 'کابینت';
        document.getElementById('finalSmdType').innerText = getMaterialName(selectedCabinet.material) || '-';
        document.getElementById('finalPower').innerText = '-';
        document.getElementById('finalBrightness').innerText = '-';
    }

    // ========== اطلاعات صفحه ==========
    document.getElementById('finalScreenSize').innerText = calculationResults.screen.width && calculationResults.screen.height ? `${calculationResults.screen.width} x ${calculationResults.screen.height} cm` : '-';
    document.getElementById('finalScreenPixel').innerText = calculationResults.screen.pixelWidth && calculationResults.screen.pixelHeight ? `${calculationResults.screen.pixelWidth} x ${calculationResults.screen.pixelHeight} px` : '-';

    if (calculationResults.modules) {
        document.getElementById('finalScreenCount').innerText = calculationResults.modules.horizontal && calculationResults.modules.vertical ? `${calculationResults.modules.horizontal} x ${calculationResults.modules.vertical}` : '-';
    } else if (calculationResults.cabinets) {
        document.getElementById('finalScreenCount').innerText = calculationResults.cabinets.horizontal && calculationResults.cabinets.vertical ? `${calculationResults.cabinets.horizontal} x ${calculationResults.cabinets.vertical}` : '-';
    }

    document.getElementById('finalArea').innerText = calculationResults.screen.area ?
        `${calculationResults.screen.area.toFixed(2)} m²` : '-';
    document.getElementById('finalTotalPixel').innerText = calculationResults.screen.totalPixels ?
        calculationResults.screen.totalPixels.toLocaleString() : '-';


    // ========== اطلاعات کنترلر ==========
    const finalControllerBrand = document.getElementById('finalControllerBrand');
    const finalControllerCount = document.getElementById('finalControllerCount');

    if (finalControllerBrand) {
        finalControllerBrand.innerText = selectedController ? selectedController.brand || selectedController.name : '-';
    }

    if (finalControllerCount) {
        // محاسبه تعداد کنترلر مورد نیاز بر اساس تعداد کارت‌ها
        const requiredCards = calculationResults.cards?.requiredCards || 1;
        const controllersNeeded = Math.ceil(requiredCards / 4); // هر کنترلر می‌تواند تا 4 کارت را پشتیبانی کند
        finalControllerCount.innerText = controllersNeeded;
    }

    // ========== اضافه کردن بخش کیفیت به HTML ==========
    // appendQualityToHTML();

    // ========== اضافه کردن بخش کارت‌ها به HTML ==========
    // appendCardInfoToHTML();

    // ========== اضافه کردن بخش پاور به HTML ==========
    appendPowerInfoToHTML();
    // ========== اضافه کردن بخش پردازنده‌ها به HTML ==========
    appendProcessorInfoToHTML(suitableProcessors);

    updateProcessorDisplay();

    caculateFinance(calculationResults);
}
/**
 * اضافه کردن اطلاعات کیفیت به HTML مرحله نهایی
 */
// function appendQualityToHTML() {
//     const finalDetails = document.getElementById('final-details');
//     if (!finalDetails) return;

//     // حذف بخش قبلی اگر وجود دارد
//     const existingQualitySection = document.getElementById('final-quality-section');
//     if (existingQualitySection) {
//         existingQualitySection.remove();
//     }

//     // ایجاد بخش جدید
//     const qualitySection = document.createElement('div');
//     qualitySection.id = 'final-quality-section';
//     qualitySection.className = 'row mt-3';

//     qualitySection.innerHTML = `
//         <div class="col-md-6">
//             <div class="border p-3 rounded bg-light">
//                 <strong>کیفیت تصویر:</strong> 
//                 <span class="badge bg-primary fs-6">${calculationResults.screen.quality || 'نامشخص'}</span>
//             </div>
//         </div>
//         <div class="col-md-6">
//             <div class="border p-3 rounded bg-light">
//                 <strong>نسبت ابعاد:</strong> 
//                 <span class="badge bg-info fs-6">${calculationResults.screen.aspectRatio || '-'}</span>
//             </div>
//         </div>
//     `;

//     finalDetails.appendChild(qualitySection);
// }
function appendCardInfoToHTML() {
    const finalDetails = document.getElementById('final-details');
    if (!finalDetails) return;

    // حذف بخش قبلی اگر وجود دارد
    const existingCardSection = document.getElementById('final-card-section');
    if (existingCardSection) {
        existingCardSection.remove();
    }

    // ایجاد بخش جدید
    const cardSection = document.createElement('div');
    cardSection.id = 'final-card-section';
    cardSection.className = 'mt-4 p-3 rounded';
    cardSection.style.backgroundColor = '#f0f7ff';
    cardSection.style.borderRight = '4px solid #0052cc';

    cardSection.innerHTML = `
        <h6 class="fw-bold mb-3" style="color: #0052cc;">
            <i class="fas fa-microchip ml-2"></i> 
            اطلاعات کارت‌ها (حداکثر ${(calculationResults.cards.maxPixelsPerCard || 650000).toLocaleString()} پیکسل هر پورت)
        </h6>
        <div class="row">
            <div class="col-md-3 mb-2">
                <div class="border p-2 rounded bg-white">
                    <small class="text-muted d-block">پیکسل کل</small>
                    <strong class="fs-5">${(calculationResults.screen.totalPixels || 0).toLocaleString()}</strong>
                </div>
            </div>
            <div class="col-md-3 mb-2">
                <div class="border p-2 rounded bg-white">
                    <small class="text-muted d-block">پورت شبکه</small>
                    <strong class="fs-5 text-primary">${calculationResults.cards.requiredCards || 0}</strong>
                </div>
            </div>
            <div class="col-md-3 mb-2">
                <div class="border p-2 rounded bg-white">
                    <small class="text-muted d-block">پیکسل هر کارت</small>
                    <strong class="fs-5">${(calculationResults.cards.pixelsPerCard || 0).toLocaleString()}</strong>
                </div>
            </div>
            <div class="col-md-3 mb-2">
                <div class="border p-2 rounded bg-white">
                    <small class="text-muted d-block">آرایش کارت‌ها (طول×ارتفاع)</small>
                    <strong class="fs-5">${calculationResults.cards.cardsInLength || 0} × ${calculationResults.cards.cardsInHeight || 0}</strong>
                </div>
            </div>
        </div>
        <div class="row mt-2">
            <div class="col-md-4">
                <small class="text-muted">پشتیبانی کارت در طول: ${calculationResults.cards.supportInLength || 1} ماژول</small>
            </div>
            <div class="col-md-4">
                <small class="text-muted">پشتیبانی کارت در ارتفاع: ${calculationResults.cards.supportInHeight || 1} ماژول</small>
            </div>
            <div class="col-md-4">
                <small class="text-muted">تعداد کارت ها: ${(calculationResults.cards.cardsInLength * calculationResults.cards.cardsInHeight) || 0}</small>
            </div>
        </div>
    `;

    finalDetails.appendChild(cardSection);
}
function appendPowerInfoToHTML() {
    if (!calculationResults.power) return;

    const finalDetails = document.getElementById('all-details');
    if (!finalDetails) return;

    // حذف بخش قبلی اگر وجود دارد
    const existingPowerSection = document.getElementById('final-power-section');
    if (existingPowerSection) {
        existingPowerSection.remove();
    }

    // ایجاد بخش جدید
    const powerSection = document.createElement('div');
    powerSection.id = 'final-power-section';
    powerSection.className = 'mt-4 p-3 rounded';
    powerSection.style.backgroundColor = '#f0fff0';
    powerSection.style.borderRight = '4px solid #28a745';
    const power = calculationResults.power;


    let powerDetails = '';
    if (calculationResults.power.recommendedPower) {
        powerDetails = `
            <div class="mt-2 p-2 bg-white rounded">
                <strong>پاور پیشنهادی:</strong> ${calculationResults.power.recommendedPower.name || ''} 
                (${calculationResults.power.recommendedPower.wattage}W) - 
                قیمت: ${parseInt(calculationResults.power.recommendedPower.price_irr).toLocaleString()} ریال
            </div>
        `;
    }

    powerSection.innerHTML = `
        <h6 class="fw-bold mb-3" style="color: #28a745;">
            <i class="fas fa-bolt ml-2"></i> 
            محاسبات پاور
        </h6>
        <div class="row">


            <div class="col-md-3 mb-2">
                <div class="border p-2 rounded bg-white">
                    <small class="text-muted d-block">تعداد ماژول</small>
                    <strong class="fs-5">${calculationResults.modules.total || 0}</strong>
                </div>
            </div>

            <div class="col-md-3 mb-2">
                <div class="border p-2 rounded bg-white">
                    <small class="text-muted d-block">پاور به ازای هر ماژول</small>
                    <strong class="fs-5">${calculationResults.power.modulesPerPower || 0}</strong>
                </div>
            </div>
            <div class="col-md-3 mb-2">
                <div class="border p-2 rounded bg-white">
                    <small class="text-muted d-block">تعداد پاور مورد نیاز</small>
                    <strong class="fs-5 text-success">${calculationResults.power.totalPowerNeeded || 0}</strong>
                </div>
            </div>
            <div class="col-md-3 mb-2">
                <div class="border p-2 rounded bg-white">
                    <small class="text-muted d-block">چینش پاور</small>

                 <div class="fw-bold">${power.powerInLength} × ${power.powerInHeight}</div>
                <div class="fw-bold">${power.powerInLength2} × 1</div>

                </div>
            </div>
           
        </div>
        ${powerDetails}
    `;

    finalDetails.appendChild(powerSection);
}
// فرض می‌کنیم که calculationResults و selectedController در جایی خارج از این تابع تعریف شده‌اند
// و calculationResults.selectedProcessor نیز وجود دارد یا باید ایجاد شود.

function appendProcessorInfoToHTML(suitableProcessors) {
    const finalDetails = document.getElementById('final-details');
    if (!finalDetails) return;

    // حذف بخش قبلی اگر وجود دارد
    const existingProcessorSection = document.getElementById('final-processor-section');
    if (existingProcessorSection) {
        existingProcessorSection.remove();
    }

    // ایجاد بخش جدید
    const processorSection = document.createElement('div');
    processorSection.id = 'final-processor-section';
    processorSection.className = 'mt-4 p-3 rounded';
    processorSection.style.backgroundColor = '#fff0f0';
    processorSection.style.borderRight = '4px solid #dc3545';

    let processorsHtml = `
        <h6 class="fw-bold mb-3" style="color: #dc3545;">
            <i class="fas fa-server ml-2"></i>
            پردازنده‌های پیشنهادی
        </h6>
    `;

    if (suitableProcessors && suitableProcessors.length > 0) {
        processorsHtml += `<div class="row">`;

        suitableProcessors.slice(0, 4).forEach((p, index) => {
            const isRecommended = index === 0 ? 'border-primary' : '';
            const recommendedBadge = index === 0 ? '<span class="badge bg-warning mt-1">پیشنهاد ویژه</span>' : '';

            // اضافه کردن data attributes برای انتخاب و اطلاعات کامل پردازنده
            processorsHtml += `
                <div class="col-md-3 mb-3">
                    <div class="border ${isRecommended} p-3 rounded bg-white h-100 processor-card"
                         data-processor-id="${p.id}"
                         data-processor-brand="${p.brand || ''}"
                         data-processor-model="${p.model || ''}"
                         data-processor-max-pixels="${p.max_pixels || ''}"
                         data-processor-network-ports="${p.network_ports || ''}"
                         data-processor-max-width="${p.max_width || ''}">
                        <strong class="d-block">${p.brand} ${p.model}</strong>
                        <small class="text-muted d-block mt-2">ظرفیت: ${p.max_pixels.toLocaleString()} پیکسل</small>
                        <small class="text-muted d-block">پورت شبکه: ${p.network_ports} پورت</small>
                        ${p.max_width ? `<small class="text-muted d-block">حداکثر عرض: ${p.max_width}px</small>` : ''}
                        ${recommendedBadge}
                    </div>
                </div>
            `;
        });

        processorsHtml += `</div>`;
    } else {
        // اطمینان از وجود calculationResults قبل از دسترسی به selectedController
        const controllerInfo = (typeof calculationResults !== 'undefined' && calculationResults.selectedController)
            ? `برای ${calculationResults.selectedController.brand || calculationResults.selectedController.name}`
            : '';
        processorsHtml += `
            <div class="alert alert-warning">
                هیچ پردازنده مناسبی برای این پروژه یافت نشد. ${controllerInfo}
            </div>
        `;
    }

    processorSection.innerHTML = processorsHtml;
    finalDetails.appendChild(processorSection);

    // --- اضافه کردن Event Listener برای انتخاب پردازنده ---
    // اطمینان از اینکه بخش پردازنده‌ها به DOM اضافه شده است
    const processorCards = processorSection.querySelectorAll('.processor-card');
    processorCards.forEach(card => {
        card.addEventListener('click', function () {
            // حذف کلاس selected از تمام کارت‌های پردازنده
            processorCards.forEach(c => c.classList.remove('border-primary'));
            // اضافه کردن کلاس selected به کارت کلیک شده
            this.classList.add('border-primary');


            // استخراج اطلاعات پردازنده انتخاب شده از data attributes
            const processorId = this.dataset.processorId;
            const selectedProcessorData = {
                id: processorId,
                brand: this.dataset.processorBrand,
                model: this.dataset.processorModel,
                max_pixels: this.dataset.processorMaxPixels,
                network_ports: this.dataset.processorNetworkPorts,
                max_width: this.dataset.processorMaxWidth
                // اگر اطلاعات دیگری نیاز دارید، از data attributes مربوطه بخوانید
            };

            // ذخیره در calculationResults
            // اطمینان از وجود calculationResults
            if (typeof calculationResults !== 'undefined') {
                calculationResults.processors.selectedProcessor = selectedProcessorData;

                console.log(selectedProcessorData)
                console.log(calculationResults)

                // --- فراخوانی تابع برای نمایش اطلاعات پردازنده انتخاب شده (اگر وجود دارد) ---
                // if (typeof displaySelectedProcessorInfo === 'function') {
                //     displaySelectedProcessorInfo(calculationResults);
                // }
            } else {
                console.error("calculationResults is not defined!");
            }
        });
    });


    $(".processor-card")[0].click();
}

function updateControllerInfo() {
    const finalControllerBrand = document.getElementById('finalControllerBrand');
    const finalControllerCount = document.getElementById('finalControllerCount');

    if (finalControllerBrand) {
        finalControllerBrand.innerText = selectedController ? selectedController.brand || selectedController.name : '-';
    }

    if (finalControllerCount && calculationResults.cards) {
        const requiredCards = calculationResults.cards.requiredCards || 1;
        const controllersNeeded = Math.ceil(requiredCards / 4);
        finalControllerCount.innerText = controllersNeeded;
    }
}
// function updateFinalCardInfo() {
//     appendCardInfoToHTML();
// }
function updateFinalPowerInfo() {
    appendPowerInfoToHTML();
}
function updateFinalProcessorInfo(suitableProcessors) {
    appendProcessorInfoToHTML(suitableProcessors);
}









function calculateUpdatedFinancials(currentInputs, originalData, powerData, modulesInfo, cardInfo, processorInfo) {
    const updatedSummary = {
        modules: 0,
        card: 0,
        processor: 0,
        power: 0,
        accessories: 0,
        totalPrice: 0
    };

    // محاسبه ماژول‌ها
    const moduleCount = parseInt(currentInputs.moduleCount) || 0;
    const moduleUnitPrice = parseInt(currentInputs.moduleUnitPrice) || 0;
    updatedSummary.modules = moduleCount * moduleUnitPrice;

    // محاسبه کارت کنترلر
    const controllerCount = parseInt(currentInputs.controllerCount) || 0;
    const controllerUnitPrice = parseInt(currentInputs.controllerUnitPrice) || 0;
    updatedSummary.card = controllerCount * controllerUnitPrice;

    // محاسبه پروسسور
    const processorCount = parseInt(currentInputs.processorCount) || 0;
    const processorUnitPrice = parseInt(currentInputs.processorUnitPrice) || 0;
    updatedSummary.processor = processorCount * processorUnitPrice;

    // محاسبه منبع تغذیه (پاور)
    const powerCount = parseInt(currentInputs.powerCount) || 0;
    const powerUnitPrice = parseInt(currentInputs.powerUnitPrice) || 0;
    updatedSummary.power = powerCount * powerUnitPrice;

    // محاسبه مجموع کل
    updatedSummary.totalPrice = updatedSummary.modules + updatedSummary.card + updatedSummary.processor + updatedSummary.power + updatedSummary.accessories;

    return updatedSummary;
}











/**
 * تابع اصلی برای نمایش و به‌روزرسانی جزئیات مالی.
 * @param {object} initialPriceSummary - خلاصه اولیه قیمت‌ها.
 * @param {object} calculationResults - نتایج اصلی محاسبات.
 * @param {Array<object>} powerData - داده‌های پاور.
 * @param {object} modulesInfo - اطلاعات ماژول‌ها.
 * @param {object} cardInfo - اطلاعات کارت کنترلر.
 * @param {object} processorInfo - اطلاعات پروسسور.
 */
function displayFinanceDetail(priceSummary) {
    const financeDetailContainer = document.querySelector('.financeDetail');
    if (!financeDetailContainer) {
        console.error("خطا: المنت با کلاس 'financeDetail' یافت نشد.");
        return;
    }
    modulesInfo = calculationResults.module;
    modules = calculationResults.modules;
    receiver = calculationResults.cards.selectedReceiver;
    processor = calculationResults.processors.recommended;
    currentPriceSummary = priceSummary;

    // priceSummary.modules = Math.floor(results.modules.total) * Math.floor(results.module.price_irr);
    // priceSummary.card = Math.floor(results.cards.totalCardsFromMatrix) * Math.floor(results.selectedReceiver.price_irr);
    // priceSummary.processor = Math.floor(results.processors.requiredCards) * Math.floor(results.processors.recommended.price_irr);
    // priceSummary.power = Math.floor(powerData[1].price_irr) * Math.floor(results.power.totalPowerNeeded)

    // تابع داخلی برای به‌روزرسانی جدول و خلاصه مالی
    const updateDisplay = () => {
        // ساختار HTML برای پیش‌فاکتور با ورودی‌های قابل ویرایش
        let invoiceTableHtml = `
            <h5 class="fw-bold mb-3" style="color: #007bff;">
                <i class="fas fa-file-invoice-dollar ml-2"></i>
                خلاصه مالی پروژه
            </h5>
            <table class="table table-bordered table-hover mb-4 text-center">
                <thead class="thead-light">
                    <tr>
                        <th>شرح کالا</th>
                        <th>تعداد</th>
                        <th>قیمت واحد (ریال)</th>
                        <th>مبلغ کل (ریال)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr id="modules-row" data-initial-count="${modulesInfo.total}" data-initial-unit-price="${modulesInfo.price_irr}">
                        <td>ماژول‌</td>
                        <td><input type="number" class="form-control form-control-sm quantity-input" value="${Math.floor(modules.total)}" min="0"></td>
                        <td><input type="number" class="form-control form-control-sm unit-price-input" value="${Math.floor(calculationResults.module.price_irr)}" min="0"></td>
                        <td class="total-amount">${currentPriceSummary.modules.toLocaleString()}</td>
                    </tr>
                    <tr id="controller-row" data-initial-count="${receiver.totalCardsFromMatrix}" data-initial-unit-price="${receiver.price_irr}">
                        <td>کارت کنترلر</td>
                        <td><input type="number" class="form-control form-control-sm quantity-input" value="${Math.floor(calculationResults.cards.totalCardsFromMatrix)}" min="0"></td>
                        <td><input type="number" class="form-control form-control-sm unit-price-input" value="${Math.floor(receiver.price_irr)}" min="0"></td>
                        <td class="total-amount">${currentPriceSummary.card.toLocaleString()}</td>
                    </tr>
                    <tr id="processor-row" data-initial-count="${processor.requiredCards}" data-initial-unit-price="${calculationResults.processors.recommended.price_irr}">
                        <td>پروسسور</td>
                        <td><input type="number" class="form-control form-control-sm quantity-input" value="${Math.floor(calculationResults.processors.requiredCards)}" min="0"></td>
                        <td><input type="number" class="form-control form-control-sm unit-price-input" value="${Math.floor(processor.price_irr)}" min="0"></td>
                        <td class="total-amount">${currentPriceSummary.processor.toLocaleString()}</td>
                    </tr>
                    <tr id="power-row" data-initial-count="${calculationResults.power.totalPowerNeeded}" data-initial-unit-price="${powerData[0].price_irr}">
                        <td>منبع تغذیه (پاور)</td>
                        <td><input type="number" class="form-control form-control-sm quantity-input" value="${Math.floor(calculationResults.power.totalPowerNeeded)}" min="0"></td>
                        <td><input type="number" class="form-control form-control-sm unit-price-input" value="${Math.floor(powerData[1].price_irr)}" min="0"></td>
                        <td class="total-amount">${currentPriceSummary.power.toLocaleString()}</td>
                    </tr>
                    <!-- ردیف لوازم جانبی اگر وجود دارد -->
                </tbody>
            </table>
        `;

        // ساختار HTML برای خلاصه مالی
        let financialSummaryHtml = `
            <div class="card mt-4 p-3 rounded" style="background-color: #f8f9fa; border: 1px solid #dee2e6;">
                       <div class="text-center">
                    <h5 class="fw-bold">
                        هزینه کل:
                        <span class="text-success fs-4">${currentPriceSummary.totalPrice.toLocaleString()} ریال</span>
                    </h5>
                </div>
            </div>
        `;

        financeDetailContainer.innerHTML = invoiceTableHtml + financialSummaryHtml;

        // اضافه کردن event listeners پس از اضافه شدن المان‌ها به DOM
        attachInputListeners();
    };

    // تابع برای اضافه کردن event listeners به input ها
    const attachInputListeners = () => {
        const inputFields = financeDetailContainer.querySelectorAll('.quantity-input, .unit-price-input');
        inputFields.forEach(input => {
            input.addEventListener('input', handleInputChange);
        });
    };

    // تابع مدیریت تغییرات ورودی
    const handleInputChange = (event) => {
        const input = event.target;
        const row = input.closest('tr');

        console.log(calculationResults);

        const quantityInput = row.querySelector('.quantity-input');
        const unitPriceInput = row.querySelector('.unit-price-input');
        const totalAmountCell = row.querySelector('.total-amount');

        const quantity = parseInt(quantityInput.value) || 0;
        const unitPrice = parseInt(unitPriceInput.value.replace(/,/g, '')) || 0; // حذف کاما قبل از تبدیل به عدد
        const totalAmount = quantity * unitPrice;

        totalAmountCell.textContent = totalAmount.toLocaleString();

        // به‌روزرسانی شیء currentPriceSummary
        const rowId = row.id;
        if (rowId === 'modules-row') {
            currentPriceSummary.modules = totalAmount;
            table = "modules";
        } else if (rowId === 'controller-row') {
            currentPriceSummary.card = totalAmount;
            table = "controller";
        } else if (rowId === 'processor-row') {
            currentPriceSummary.processor = totalAmount;
            table = "processor";
        } else if (rowId === 'power-row') {
            currentPriceSummary.power = totalAmount;
            table = "power";
        }

        // محاسبه و به‌روزرسانی مجموع کل
        currentPriceSummary.totalPrice = currentPriceSummary.modules + currentPriceSummary.card + currentPriceSummary.processor + currentPriceSummary.power; // + accessories

        // به‌روزرسانی نمایش هزینه کل
        const totalCostSpan = financeDetailContainer.querySelector('.text-success.fs-4');
        if (totalCostSpan) {
            totalCostSpan.textContent = currentPriceSummary.totalPrice.toLocaleString() + ' ریال';
        }

        updateDB(table, unitPrice, calculationResults);
    };

    // فراخوانی تابع برای نمایش اولیه
    updateDisplay();

    // برگرداندن تابع updateDisplay برای امکان فراخوانی مجدد در صورت نیاز (مثلا از جای دیگر)
    return {
        updateDisplay: updateDisplay,
        getCurrentSummary: () => currentPriceSummary
    };





}




function updateDB(table, unitPrice, calculationResults) {


    $.ajax({
        url: '/api/v1/prices/update-price',
        type: 'POST',
        data: {
            type_id: calculationResults.module.id,
            type: table,
            price: unitPrice
        },
        success: function (response) {
            // کاری که بعد از موفقیت آمیز بودن درخواست انجام می‌شود
            console.log("Price updated successfully!");
        },
        error: function (xhr, status, error) {
            // کاری که در صورت بروز خطا انجام می‌شود
            console.error("Error updating price: " + error);
        }
    });

}














function caculateFinance(calculationResults) {
    const results = calculationResults;
    const priceSummary = {
        modules: 0,
        card: 0,
        processor: 0,
        power: 0,
        accessories: 0,
        totalPrice: 0
    };

    console.log(results);


    priceSummary.modules = Math.floor(results.modules.total) * Math.floor(results.module.price_irr);
    priceSummary.card = Math.floor(results.cards.totalCardsFromMatrix) * Math.floor(results.cards.selectedReceiver.price_irr);
    priceSummary.processor = Math.floor(results.processors.requiredCards) * Math.floor(results.processors.recommended.price_irr);
    priceSummary.power = Math.floor(powerData[1].price_irr) * Math.floor(results.power.totalPowerNeeded)

    priceSummary.totalPrice = Object.values(priceSummary).reduce((sum, val) => sum + val, 0);

    displayFinanceDetail(priceSummary);
}

function createFinalOutputForDatabase() {
    const createdBy = getUserIdFromSomewhere();   // متغیر فرضی

    const projectData = {
        created_by: createdBy,
        project_name: document.getElementById('project_title')?.value || "Project Name Undefined",
        project_type: currentEnv || 'Unknown',
        status: document.getElementById('status')?.value || "Undefined",
        customer_id: document.getElementById('customer')?.value || "0",

        province: document.getElementById('province')?.value || "Undefined",
        city: document.getElementById('city')?.value || "Undefined",
        execution_address: document.getElementById('address')?.value || "Undefined",
        // محاسبات صفحه
        screen_width_cm: calculationResults.screen.width,
        screen_height_cm: calculationResults.screen.height,
        screen_area_m2: calculationResults.screen.area,


        screen_pixels_width: calculationResults.screen.pixelWidth,
        screen_pixels_height: calculationResults.screen.pixelHeight,
        screen_total_pixels: calculationResults.screen.totalPixels,
        screen_quality: calculationResults.screen.quality,
        screen_aspect_ratio: calculationResults.screen.aspectRatio,

        // محاسبات ماژول و کابینت
        total_modules_required: calculationResults.modules ? calculationResults.modules.total : 0,
        total_cabinets_required: calculationResults.cabinets ? calculationResults.cabinets.total : 0,

        // محاسبات توان و کارت
        total_power_needed_kw: calculationResults.power ? calculationResults.power.totalPowerNeeded : 0,
        required_cards: calculationResults.cards ? calculationResults.cards.requiredCards : 0,

        // شناسه تجهیزات انتخاب شده
        module_id: selectedModule ? selectedModule.id : null,
        module_code: selectedModule ? selectedModule.module_code : null,
        module_name: selectedModule ? selectedModule.name : null,
        module_pixel_pitch: selectedModule ? selectedModule.pixel_pitch : null,
        module_pixels: selectedModule ? selectedModule.pixels_x + 'x' + selectedModule.pixels_y : null,
        module_size: selectedModule ? selectedModule.module_width + 'x' + selectedModule.module_height : null,
        module_calc_horizontal: calculationResults ? calculationResults.modules.horizontal : null,
        module_calc_vertical: calculationResults ? calculationResults.modules.vertical : null,
        module_calc_total: calculationResults ? calculationResults.modules.total : null,

        power_modules_per_power: calculationResults ? calculationResults.power.modulesPerPower : null,
        power_total_needed: calculationResults ? calculationResults.power.totalPowerNeeded : null,
        power_in_length: calculationResults ? calculationResults.power.powerInLength : null,
        power_in_length2: calculationResults ? calculationResults.power.powerInLength2 : null,
        power_in_height: calculationResults ? calculationResults.power.powerInHeight : null,
        power_recommended_power: calculationResults ? calculationResults.power.totalPowerNeeded : null,
        card_max_pixels_per_card: calculationResults ? calculationResults.cards.maxPixelsPerCard : null,
        card_required_cards: calculationResults ? calculationResults.cards.requiredCards : null,
        card_pixels_per_card: calculationResults ? calculationResults.cards.pixelsPerCard : null,

        card_support_in_length: calculationResults ? calculationResults.cards.supportInLength : null,
        card_support_in_height: calculationResults ? calculationResults.cards.supportInHeight : null,
        card_in_height: calculationResults ? calculationResults.cards.cardsInHeight : null,
        card_in_length: calculationResults ? calculationResults.cards.cardsInLength : null,
        total_cards_from_matrix: calculationResults ? calculationResults.cards.totalCardsFromMatrix : null,

        processor_id: calculationResults ? calculationResults.processors.selectedProcessor.id : null,
        processor_info: calculationResults ? calculationResults.processors.selectedProcessor.model : null,
        processor_suitable_json: calculationResults ? JSON.stringify(calculationResults.processors.selectedProcessor) : null,
        processor_rec_id: calculationResults ? calculationResults.processors.recommended.id : null,
        processor_rec_brand: calculationResults ? calculationResults.processors.recommended.brand : null,
        processor_rec_model: calculationResults ? calculationResults.processors.recommended.model : null,
        processor_rec_max_pixels: calculationResults ? calculationResults.processors.recommended.max_pixels : null,
        processor_rec_network_ports: calculationResults ? calculationResults.processors.recommended.network_ports : null,




        cabinet_id: selectedCabinet ? selectedCabinet.id : null,
        cabinet_info: selectedCabinet ? selectedCabinet.name + ' - ' + selectedCabinet.description : null,

        controller_id: selectedController ? selectedController.id : null,
        controller_brand: selectedController ? selectedController.brand : null,

        totalPrice_card: currentPriceSummary.card,
        totalPrice_modules: currentPriceSummary.modules,
        totalPrice_power: currentPriceSummary.power,
        totalPrice_processor: currentPriceSummary.processor,
        totalPrice: currentPriceSummary.totalPrice,

        price_card: $("tr#controller-row input.form-control.form-control-sm.unit-price-input")[0].value,
        price_modules: $("tr#modules-row input.form-control.form-control-sm.unit-price-input")[0].value,
        price_power: $("tr#power-row input.form-control.form-control-sm.unit-price-input")[0].value,
        price_processor: $("tr#processor-row input.form-control.form-control-sm.unit-price-input")[0].value,

        count_card: $("tr#controller-row input.form-control.form-control-sm.quantity-input")[0].value,
        count_modules: $("tr#modules-row input.form-control.form-control-sm.quantity-input")[0].value,
        count_power: $("tr#power-row input.form-control.form-control-sm.quantity-input")[0].value,
        count_processor: $("tr#processor-row input.form-control.form-control-sm.quantity-input")[0].value,

        receiver_id: calculationResults.cards.selectedReceiver.id,
        receiver_brand: calculationResults.cards.selectedReceiver.brand,
        receiver_model: calculationResults.cards.selectedReceiver.model,
        receiver_max_pixels: calculationResults.cards.selectedReceiver.max_pixels,



        // اطلاعات اضافی
        project_environment: currentEnv || 'Unknown',
        created_at: new Date().toISOString(),
        updated_at: new Date().toISOString(),
        offer_date: document.getElementById('offer_date')?.value || "نامشخص",
        start_date: document.getElementById('start_date')?.value || "نامشخص",
        end_date: document.getElementById('end_date')?.value || "نامشخص",
    };

    // console.log(projectData);
    // return;

    const finalArrayForAPI = [projectData];

    console.log('آرایه نهایی برای ارسال به API:', finalArrayForAPI);

    return finalArrayForAPI;
}


// --- 3. مدیریت رویداد کلیک برای دکمه ---
document.addEventListener('DOMContentLoaded', () => {
    const saveButton = document.getElementById('final');

    if (saveButton) {
        saveButton.addEventListener('click', async () => {
            console.log("دکمه 'final' کلیک شد. شروع فرآیند ذخیره سازی...");

            const projectData = createFinalOutputForDatabase();

            if (projectData && projectData.length > 0) {
                await saveCalculationToDatabase(projectData);
            } else {
                console.warn("هیچ داده ای برای ذخیره وجود ندارد.");
                // alert("داده های محاسبه شده خالی هستند. عملیات لغو شد.");


            }
        });
        console.log("Event Listener برای دکمه 'final' با موفقیت اضافه شد.");
    } else {
        console.error("خطا: دکمه با شناسه 'final' در صفحه یافت نشد.");
    }
});
function saveCalculationToDatabase(dataToSend) {
    const apiUrl = window.location.origin + '/api/v1/projects/add';

    console.log(`شروع ارسال ${dataToSend.length} آیتم به: ${apiUrl}`);

    $.ajax({
        url: apiUrl,
        method: 'POST',
        data: JSON.stringify(dataToSend),
        contentType: 'application/json',
        dataType: 'json',

        beforeSend: function () {
            console.log('⏳ در حال ارسال داده‌ها به سرور ...');
        },

        success: function (result) {
            console.log('✅ ارسال داده با موفقیت انجام شد:', result);
            // alert('داده‌های پروژه با موفقیت ذخیره شدند!');

            console.log(result);

            window.location.replace('/Project/Finance/' + result.id);

        },

        error: function (xhr, status, error) {
            console.error('❌ خطا در ارسال داده به API:', error);

            // پیام‌های تشخیصی مفید برای دیباگ:
            console.group('جزئیات خطا');
            console.log('وضعیت:', status);
            console.log('HTTP Status Code:', xhr.status);
            console.log('پاسخ سرور:', xhr.responseText ? xhr.responseText.substring(0, 200) + '...' : 'پاسخی از سرور دریافت نشد.');
            console.groupEnd();

            if (xhr.status === 0) {
                console.error("توصیه: اطمینان حاصل کنید که سرور CodeIgniter با دستور 'php spark serve' در حال اجراست و URL صحیح است.");
            } else {
                alert(`خطا در ذخیره‌سازی: ${xhr.status} ${error}`);
            }
        },

        complete: function () {
            console.log('🚀 عملیات ارسال داده به پایان رسید.');
        }
    });
}


/**
 * تابع کمکی برای نام جنس
 */
function getMaterialName(material) {
    const materials = {
        'aluminum': 'آلومینیوم',
        'iron': 'آهن',
        'steel': 'استیل',
        'composite': 'کامپوزیت'
    };
    return materials[material] || material;
}

/**
 * تابع تشخیص کیفیت صفحه
 */
function getScreenQuality(pixelWidth, pixelHeight) {
    const totalPixels = pixelWidth * pixelHeight;

    const qualities = [
        { name: '8K UHD', minPixels: 7680 * 4320 },
        { name: '4K UHD', minPixels: 3840 * 2160 },
        { name: '2K', minPixels: 2048 * 1080 },
        { name: 'Full HD', minPixels: 1920 * 1080 },
        { name: 'HD', minPixels: 1280 * 720 },
        { name: 'SD', minPixels: 720 * 576 }
    ];

    for (let quality of qualities) {
        if (totalPixels >= quality.minPixels) {
            return quality.name;
        }
    }

    return 'Low Resolution';
}

/**
 * تابع تشخیص نسبت ابعاد
 */
function getAspectRatioText(width, height) {
    const ratio = width / height;
    const tolerance = 0.05;

    if (Math.abs(ratio - 16 / 9) < tolerance) return '16:9 (عریض)';
    if (Math.abs(ratio - 4 / 3) < tolerance) return '4:3 (استاندارد)';
    if (Math.abs(ratio - 21 / 9) < tolerance) return '21:9 (سینمایی)';
    if (Math.abs(ratio - 32 / 9) < tolerance) return '32:9 (فوق عریض)';
    if (Math.abs(ratio - 1) < tolerance) return '1:1 (مربع)';

    return `${width}:${height} (سفارشی)`;
}

// =====================================================
// توابع نمایش
// =====================================================

/**
 * نمایش ماژول‌ها
 */
function displayModules(environment) {
    const modulesList = document.getElementById('modulesList');
    const filteredModules = modulesData.filter(m => m.environment === environment);

    modulesList.innerHTML = '';

    if (filteredModules.length === 0) {
        modulesList.innerHTML = '<div class="col-12"><p class="text-center text-muted">هیچ ماژولی برای این محیط یافت نشد</p></div>';
        return;
    }

    filteredModules.forEach(module => {
        const moduleCard = document.createElement('div');
        moduleCard.className = 'col-lg-4 col-md-6';
        moduleCard.innerHTML = `
            <div class="module-card" data-module-id="${module.id}">
                <div class="d-flex justify-content-between align-items-start">
                    <span class="module-code">${module.module_code}</span>
                    <span class="badge ${module.environment === 'indoor' ? 'badge-indoor' : 'badge-outdoor'}">${module.environment === 'indoor' ? 'ایندور' : 'اوت دور'}</span>
                </div>
                <p class="mb-1 EN fw-bold">${module.name}</p>
                ${module.card_support_in_lenght ? `
                ` : ''}
            </div>
        `;
        modulesList.appendChild(moduleCard);
    });

    document.querySelectorAll('[data-module-id]').forEach(card => {
        card.addEventListener('click', function () {
            document.querySelectorAll('[data-module-id]').forEach(c => c.classList.remove('selected'));
            document.querySelectorAll('[data-cabinet-id]').forEach(c => c.classList.remove('selected'));
            this.classList.add('selected');
            const moduleId = this.dataset.moduleId;
            selectedModule = modulesData.find(m => m.id == moduleId);
            selectedCabinet = null;

            document.getElementById('selectedModuleInfo').style.display = 'block';
            document.getElementById('selectedCabinetInfo').style.display = 'none';
            document.getElementById('selectedModuleName').innerText = selectedModule.name;
            document.getElementById('selectedModuleDetails').innerHTML = `
                کد: ${selectedModule.module_code} | ابعاد: ${selectedModule.module_width / 10}x${selectedModule.module_height / 10}cm | پیکسل: ${selectedModule.pixels_x}x${selectedModule.pixels_y}
            `;

            // محاسبه مجدد
            updateCalculations();
        });
    });
}
/**
 * نمایش نسبت‌های ابعاد
 */
function displayAspectRatios() {
    const list = document.getElementById('aspectRatioList');
    if (!list) return;

    list.innerHTML = '';

    aspectRatios.forEach((ratio, index) => {
        const badge = document.createElement('span');
        badge.className = `badge bg-light text-dark p-3 aspect-ratio-badge ${index === 0 ? 'active' : ''}`;
        badge.setAttribute('data-ratio', ratio.ratio_code);
        badge.setAttribute('data-width', ratio.width_ratio);
        badge.setAttribute('data-height', ratio.height_ratio);
        badge.style.cursor = 'pointer';
        badge.style.fontSize = '14px';
        badge.innerText = ratio.name;

        badge.addEventListener('click', function () {
            document.querySelectorAll('.aspect-ratio-badge').forEach(b => {
                b.classList.remove('active', 'bg-primary', 'text-white');
                b.classList.add('bg-light', 'text-dark');
            });
            this.classList.remove('bg-light', 'text-dark');
            this.classList.add('active', 'bg-primary', 'text-white');

            applyAspectRatio(parseInt(this.dataset.width), parseInt(this.dataset.height));
        });

        list.appendChild(badge);
    });
}

/**
 * نمایش کابینت‌ها
 */
function displayCabinets() {
    const cabinetsList = document.getElementById('cabinetsList');
    if (!cabinetsList) return;

    cabinetsList.innerHTML = '';

    cabinetsData.forEach(cabinet => {
        const cabinetCard = document.createElement('div');
        cabinetCard.className = 'col-lg-4 col-md-6';

        let materialColor = 'bg-secondary';
        if (cabinet.material === 'aluminum') materialColor = 'bg-info';
        else if (cabinet.material === 'iron') materialColor = 'bg-secondary';
        else if (cabinet.material === 'steel') materialColor = 'bg-primary';
        else if (cabinet.material === 'composite') materialColor = 'bg-success';

        cabinetCard.innerHTML = `
            <div class="module-card" data-cabinet-id="${cabinet.id}">
                <div class="d-flex justify-content-between align-items-start">
                    <span class="module-code">${cabinet.cabinet_code}</span>
                    <span class="badge ${materialColor} text-white">${getMaterialName(cabinet.material)}</span>
                </div>
                <p class="mb-1 fw-bold">${cabinet.name}</p>
            </div>
        `;
        cabinetsList.appendChild(cabinetCard);
    });

    document.querySelectorAll('[data-cabinet-id]').forEach(card => {
        card.addEventListener('click', function () {
            document.querySelectorAll('[data-cabinet-id]').forEach(c => c.classList.remove('selected'));
            this.classList.add('selected');
            const cabinetId = this.dataset.cabinetId;
            selectedCabinet = cabinetsData.find(c => c.id == cabinetId);

            document.getElementById('selectedCabinetInfo').style.display = 'block';
            document.getElementById('selectedCabinetName').innerText = selectedCabinet.name;
            document.getElementById('selectedCabinetDetails').innerHTML = `
                کد: ${selectedCabinet.cabinet_code} | ابعاد: ${selectedCabinet.width / 10}x${selectedCabinet.height / 10}cm | جنس: ${getMaterialName(selectedCabinet.material)} | IP: ${selectedCabinet.ip_rating}
            `;

            // محاسبه مجدد
            updateCalculations();
        });
    });
}

/**
 * نمایش کنترلرها
 */
function displayControllers() {
    const list = document.getElementById('controllerList');
    if (!list) return;

    list.innerHTML = '';

    controllersBrandData.forEach(controller => {
        const col = document.createElement('div');
        col.className = 'col-lg-3 col-md-6 mb-3';
        col.innerHTML = `
            <div class="card module-card" data-controller-id="${controller.id}" data-controller-brand="${controller.brand}">
                <div class="card-body text-center">
                    <h5 class="card-title fw-bold">${controller.brand}</h5>
                </div>
            </div>
        `;
        list.appendChild(col);
    });

    document.querySelectorAll('[data-controller-id]').forEach(card => {
        card.addEventListener('click', function () {
            document.querySelectorAll('[data-controller-id]').forEach(c => c.classList.remove('selected'));
            this.classList.add('selected');
            var Brand = $(this).data("controller-brand");
            const controllerId = this.dataset.controllerId;
            selectedController = controllersBrandData.find(c => c.id == controllerId);



            // پیدا کردن پردازنده‌های مناسب برای برند انتخاب شده
            if (calculationResults.screen && calculationResults.screen.totalPixels) {

                const matchedReceivers = selectReceivers(calculationResults, ReceiversData, Brand);
                displayReceivers(calculationResults);

                // console.log(calculationResults);
                // findSuitableProcessors();
                // displayReceivers(calculationResults, ReceiversData, Brand);
                calculationResults.cards.selectedReceiver = matchedReceivers[0];

                $('.receiver-card')[0].click();




            }
        });
    });


    document.querySelectorAll('[data-mode]').forEach(card => {
        card.addEventListener('click', function () {
            document.querySelectorAll('[data-mode]').forEach(c => c.classList.remove('selected'));
            this.classList.add('selected');
            const mode = this.dataset.mode; // offline or online
            // online
            if (mode == "online") {
                applyHdmiFilterToProcessors();
            }
            // offline
            if (mode == "offline") {
                removeBoxPlayersWithHdmi();
            }

            if (mode == "both") {
                findSuitableProcessors();
            }

            updateFinalStep(calculationResults);

        });
    });
}



function findMode() {


}













/**
 * نمایش رسیورهای مناسب
 */
function displayReceivers(calculationResults) {
    const list = document.getElementById('receiverList');


    if (!list) return;

    list.innerHTML = '';

    // گرفتن همه رسیورهای مناسب طبق تابع جدید
    const matchedReceivers = calculationResults.cards.availableReceivers;

    console.log(matchedReceivers);


    if (!matchedReceivers || matchedReceivers.length === 0) {
        list.innerHTML = `
            <div class="alert alert-warning text-center">
                هیچ رسیور مطابق با شرایط پیدا نشد.
            </div>
        `;
        return;
    }


    list.innerHTML = `<hr/><hr/>
                        <h4 class="fs-18 fw-semibold">انتخاب رسیور</h4>

        `;


    matchedReceivers.forEach(receiver => {
        const col = document.createElement('div');
        col.className = 'col-lg-3 col-md-6 mb-3';

        col.innerHTML = `
            <div class="card module-card receiver-card" data-receiver-id="${receiver.id}">
                <div class="card-body text-center">
                    <h5 class="card-title fw-bold">${receiver.receiver_code}</h5>
                    <small>${receiver.brand}</small><br>
                    <small>پیکسل: ${receiver.max_pixels}</small><br>
                    <small>پورت شبکه: ${receiver.output_ports}</small>
                </div>
            </div>
        `;

        list.appendChild(col);
    });


    // رویدادهای کلیک روی کارت‌ها
    document.querySelectorAll('[data-receiver-id]').forEach(card => {
        card.addEventListener('click', function () {

            // حذف انتخاب قبلی
            document.querySelectorAll('[data-receiver-id]').forEach(c => c.classList.remove('selex'));

            // انتخاب جدید
            this.classList.add('selex');
            const receiverId = this.dataset.receiverId;
            calculationResults.cards.selectedReceiver = matchedReceivers.find(r => r.id == receiverId);

        });
    });
}







function selectReceivers(calculationResults, receiversData, Brand) {

    if (!receiversData || receiversData.length === 0) {
        console.error("لیست رسیورها خالی است");
        return [];
    }

    if (!calculationResults.module) {
        console.error("ماژول انتخاب نشده");
        return [];
    }

    const module = calculationResults.module;

    const modulePixelsX = module.pixels_x || 0;
    const modulePixelsY = module.pixels_y || 0;
    const moduleWidth = module.module_width || 0;
    const moduleHeight = module.module_height || 0;
    const requiredBrand = Brand || null;
    const requiredNetworkPorts = module.network_ports || 1;
    const requiredType = module.environment || "standard";

    const totalPixels = modulePixelsX * modulePixelsY;


    // console.log("requiredNetworkPorts : " + requiredNetworkPorts);
    // console.log("requiredType : " + requiredType);
    // console.log("requiredBrand : " + requiredBrand);
    // console.log("moduleHeight : " + moduleHeight);
    // console.log("moduleWidth : " + moduleWidth);
    // console.log("modulePixelsY : " + modulePixelsY);
    // console.log("modulePixelsX : " + modulePixelsX);


    // فیلتر همه رسیورهای مناسب
    const matchedReceivers = receiversData.filter(r => {
        const maxPixels = parseInt(r.max_pixels, 10) || 0;
        const maxWidth = parseInt(r.max_width, 10) || 0;
        const maxHeight = parseInt(r.max_height, 10) || 0;
        const output_ports = parseInt(r.output_ports);



        return (
            (requiredBrand ? r.brand === requiredBrand : true) &&
            (output_ports >= requiredNetworkPorts) &&
            (maxPixels >= totalPixels)
        );
    });

    console.log(matchedReceivers);

    // ذخیره آرایه در calculationResults
    calculationResults.cards.availableReceivers = matchedReceivers;

    return matchedReceivers;
}





// تابعی برای انتخاب بهترین رسیور بر اساس محاسبات
function selectBestReceiver(calculationResults, receiversData) {
    // بررسی اولیه برای اطمینان از وجود داده‌ها
    if (!receiversData || receiversData.length === 0) {
        console.error("لیست رسیورها خالی است!");
        // در صورت خالی بودن، می‌توانیم null برگردانیم یا یک شیء خالی
        calculationResults.cards.selectedReceiver = null;
        calculationResults.receiverCountInfo = null;
        return null;
    }

    // 1. محاسبه مجموع پیکسل‌ها و ابعاد مورد نیاز از ماژول‌ها
    let totalPixelsNeeded = 0;
    let maxWidthNeeded = 0;
    let maxHeightNeeded = 0;
    let receiverMaxPixels = 0;
    let requiredType = 'standard'; // پیش‌فرض

    // بررسی اینکه آیا calculationResults.module یک آبجکت است و دارای ویژگی‌های لازم می‌باشد
    // console.log("اطلاعات ماژول:", calculationResults.module);
    if (calculationResults.module && typeof calculationResults.module === 'object' && !Array.isArray(calculationResults.module)) {
        const module = calculationResults.module; // مستقیماً خود آبجکت ماژول

        // استخراج مقادیر از آبجکت ماژول
        // فرض می‌کنیم فیلدها pixels_x, pixels_y, module_width, module_height, environment هستند
        const modulePixelsX = module.pixels_x || 0;
        const modulePixelsY = module.pixels_y || 0;
        const moduleWidth = module.module_width || 0;
        const moduleHeight = module.module_height || 0;
        const moduleEnvironment = module.environment || 'standard'; // مقدار پیش‌فرض

        totalPixelsNeeded = modulePixelsX * modulePixelsY;
        maxWidthNeeded = moduleWidth;
        maxHeightNeeded = moduleHeight;
        requiredType = moduleEnvironment; // تنظیم نوع بر اساس ماژول

        // اگر نوع نیاز به اولویت‌بندی دارد (مثلا fine_pitch بر standard اولویت دارد)
        // این منطق باید بر اساس قوانین دقیق شما تنظیم شود.
        // در کد اصلی شما، این بخش برای آرایه‌ای از ماژول‌ها بود، اینجا باید ساده‌تر شود.
        // اگر فقط یک ماژول داریم، نوع همان نوع ماژول است.
        // اگر ماژول‌ها ممکن است انواع متفاوتی داشته باشند و نیاز به ترکیبی باشد، این بخش پیچیده‌تر می‌شود.
        // فعلا فرض می‌کنیم یک نوع اصلی داریم.

    } else {
        console.error("اطلاعات ماژول یا ساختار آن نامعتبر است.");
        calculationResults.cards.selectedReceiver = null;
        calculationResults.receiverCountInfo = null;
        return null;
    }

    // اگر مجموع پیکسل‌ها صفر بود، خروج
    if (totalPixelsNeeded === 0) {
        console.error("مجموع پیکسل‌های مورد نیاز محاسبه نشد (احتمالاً مقادیر ماژول صفر هستند).");
        calculationResults.cards.selectedReceiver = null;
        calculationResults.receiverCountInfo = null;
        return null;
    }

    // console.log(`پیکسل مورد نیاز: ${totalPixelsNeeded}, ابعاد: ${maxWidthNeeded}x${maxHeightNeeded}, نوع: ${requiredType}`);

    // 2. فیلتر کردن رسیورها بر اساس نوع محیط و حداقل پیکسل
    const potentialReceivers = receiversData.filter(receiver => {
        // تبدیل مقادیر به عدد و مدیریت خطاهای احتمالی
        const receiverMaxPixels = parseInt(receiver.max_pixels, 10) || 0;
        const receiverMaxWidth = parseInt(receiver.max_width, 10) || 0;
        const receiverMaxHeight = parseInt(receiver.max_height, 10) || 0;

        // چک کردن نوع رسیور با نوع مورد نیاز
        // فرض می‌کنیم تطابق دقیق نوع لازم است
        const typeMatch = (receiver.type === requiredType);

        // چک کردن حداقل ظرفیت پیکسل مورد نیاز
        const pixelCapacityMatch = (receiverMaxPixels >= totalPixelsNeeded);

        // چک کردن تطابق ابعاد (عرض و ارتفاع)
        const dimensionMatch = (receiverMaxWidth >= maxWidthNeeded && receiverMaxHeight >= maxHeightNeeded);

        // همه شرایط باید برقرار باشند
        return typeMatch && pixelCapacityMatch && dimensionMatch;
    });

    // 3. انتخاب بهترین رسیور از بین رسیورهای فیلتر شده
    let bestReceiver = null;
    if (potentialReceivers.length > 0) {
        // مرتب‌سازی رسیورهای بالقوه:
        // اولویت با کمترین max_pixels (نزدیک‌ترین ظرفیت به نیاز)
        // سپس اولویت با کمترین قیمت (price_irr)
        potentialReceivers.sort((a, b) => {
            const pixelsA = parseInt(a.max_pixels, 10) || 0;
            const pixelsB = parseInt(b.max_pixels, 10) || 0;
            const priceA = parseInt(a.price_irr, 10) || 0; // فرض می‌کنیم قیمت در price_irr است
            const priceB = parseInt(b.price_irr, 10) || 0;

            if (pixelsA !== pixelsB) {
                return pixelsA - pixelsB; // کمترین پیکسل اول
            }
            return priceA - priceB; // اگر پیکسل‌ها برابر بود، ارزان‌ترین اول
        });
        bestReceiver = potentialReceivers[0]; // بهترین رسیور، اولین عنصر پس از مرتب‌سازی است
    } else {
        // 4. Fallback: اگر هیچ رسیوری با شرایط اولیه یافت نشد
        // انتخاب رسیوری با بیشترین ظرفیت پیکسل (max_pixels) از کل لیست
        console.warn("هیچ رسیوری با شرایط دقیق (نوع، ابعاد، و پیکسل) یافت نشد. در حال جستجو برای رسیور با بیشترین ظرفیت پیکسل.");

        // ایجاد یک کپی از receiversData برای مرتب‌سازی بدون تغییر آرایه اصلی
        const sortedByMaxPixels = [...receiversData].sort((a, b) => {
            const pixelsA = parseInt(a.max_pixels, 10) || 0;
            const pixelsB = parseInt(b.max_pixels, 10) || 0;
            return pixelsB - pixelsA; // بیشترین پیکسل اول
        });

        // اگر لیست مرتب شده خالی نبود، اولین عنصر (با بیشترین پیکسل) را انتخاب می‌کنیم
        if (sortedByMaxPixels.length > 0) {
            bestReceiver = sortedByMaxPixels[0];
            // توجه: این رسیور ممکن است الزاما نوع یا ابعاد مورد نیاز را نداشته باشد.
            // باید بررسی شود که آیا این fallback قابل قبول است یا باید پیام خطا داد.
        } else {
            console.error("هیچ رسیوری در لیست وجود ندارد، حتی برای fallback.");
            bestReceiver = null;
        }
    }

    // 5. ذخیره نتایج در calculationResults
    if (bestReceiver) {
        console.log("رسیور انتخاب شده:", bestReceiver);
        calculationResults.cards.selectedReceiver = bestReceiver; // ذخیره شیء کامل رسیور

        // محاسبه تعداد مورد نیاز رسیور
        // فرض می‌کنیم تابع calculateReceiverCount به صورت جداگانه تعریف شده است
        // یا منطق آن را مستقیماً اینجا پیاده‌سازی می‌کنیم.
        const receiverCapacity = parseInt(bestReceiver.max_pixels, 10) || 0;
        if (receiverCapacity > 0) {
            // استفاده از Math.ceil برای گرد کردن به بالا و اطمینان از پوشش کامل پیکسل‌ها
            calculationResults.receiverCountInfo = Math.ceil(totalPixelsNeeded / receiverCapacity);
        } else {
            // اگر ظرفیت رسیور صفر یا نامعتبر بود، حداقل 1 در نظر می‌گیریم
            calculationResults.receiverCountInfo = 1;
            console.warn(`ظرفیت پیکسل رسیور ${bestReceiver.id} نامعتبر است، تعداد رسیور 1 در نظر گرفته شد.`);
        }

        // اینجا می‌توانید تابع محاسبه قیمت نهایی را فراخوانی کنید، اگر نیاز است
        // priceCalculationFunction(calculationResults);

    } else {
        // اگر هیچ رسیوری، حتی در fallback، یافت نشد
        console.error("خطای بحرانی: هیچ رسیور مناسبی یافت نشد!");
        calculationResults.cards.selectedReceiver = null;
        calculationResults.receiverCountInfo = null;
    }


    // console.log(calculationResults.selectedReceiver.max_pixels);
    // console.log(calculateReceiverCount(totalPixelsNeeded, calculationResults.selectedReceiver.max_pixels));



    return bestReceiver; // بازگرداندن بهترین رسیور انتخاب شده
}



function displaySelectedReceiverInfo(calculationResults) {
    const targetContainer = document.querySelector('.receiver'); // المنت هدف برای نمایش اطلاعات رسیور
    if (!targetContainer) {
        console.warn("هشدار: المنت هدف برای نمایش رسیور با کلاس 'card-body receiver' یافت نشد.");
        return;
    }

    const selectedReceiver = calculationResults.cards.availableReceivers;

    // پاک کردن محتوای قبلی المنت هدف
    targetContainer.innerHTML = '';

    // اگر رسیور انتخاب نشده باشد، پیام مناسب نمایش داده می‌شود
    if (!selectedReceiver) {
        targetContainer.innerHTML = '<p>هیچ رسیوری برای نمایش انتخاب نشده است.</p>';
        console.log("اطلاعات رسیور: رسیور انتخاب نشده است.");
        return;
    }

    // استخراج و قالب‌بندی اطلاعات رسیور
    const receiverName = selectedReceiver.receiver_code || 'نامعلوم';
    const receiverId = selectedReceiver.id || 'نامعلوم';

    // تلاش برای تبدیل قیمت به عدد صحیح و سپس قالب‌بندی آن
    const price = typeof selectedReceiver.price_irr === 'number' ? selectedReceiver.price_irr : parseInt(selectedReceiver.price_irr, 10);
    const receiverPrice = !isNaN(price) ? `${price.toLocaleString()} ریال` : 'ناموجود';

    // تلاش برای تبدیل حداکثر پیکسل به عدد صحیح و سپس قالب‌بندی آن
    const maxPixels = typeof selectedReceiver.max_pixels === 'number' ? selectedReceiver.max_pixels : parseInt(selectedReceiver.max_pixels, 10);
    const receiverMaxPixels = !isNaN(maxPixels) ? maxPixels.toLocaleString() : 'نامشخص';

    const receiverDimensions = `${selectedReceiver.max_width || '?'}x${selectedReceiver.max_height || '?'}`;
    const receiverType = selectedReceiver.type || 'نامشخص';
    const receiverUrl = selectedReceiver.url || '#';

    // ایجاد بخش جدید با ساختار مشابه بخش پاور
    const receiverSection = document.createElement('div');
    receiverSection.id = 'selected-receiver-info'; // شناسه جدید برای بخش رسیور
    receiverSection.className = 'mt-4 p-3 rounded';
    receiverSection.style.backgroundColor = '#e7f3ff'; // رنگ پس‌زمینه متفاوت برای تمایز
    receiverSection.style.borderRight = '4px solid #007bff'; // رنگ حاشیه متفاوت

    // تنظیم محتوای HTML بخش رسیور با استفاده از ساختار 4 ستونی
    receiverSection.innerHTML = `
        <h6 class="fw-bold mb-3" style="color: #007bff;">
            <i class="fas fa-tv ml-2"></i> <!-- آیکون مرتبط با نمایشگر/رسیور -->
            اطلاعات رسیور انتخاب شده
        </h6>
        <div class="row">
            <div class="col-md-3 mb-2">
                <div class="border p-2 rounded bg-white">
                    <small class="text-muted d-block">نام رسیور</small>
                    <strong class="fs-5">${receiverName}</strong>
                </div>
            </div>
    
            <div class="col-md-3 mb-2">
                <div class="border p-2 rounded bg-white">
                    <small class="text-muted d-block">حداکثر پیکسل</small>
                    <strong class="fs-5">${receiverMaxPixels}</strong>
                </div>
            </div>
      
             <div class="col-md-3 mb-2">
                <div class="border p-2 rounded bg-white">
                    <small class="text-muted d-block">ابعاد (عرضxارتفاع)</small>
                    <strong class="fs-5">${receiverDimensions}</strong>
                </div>
            </div>
            <div class="col-md-3 mb-2">
                <div class="border p-2 rounded bg-white">
                    <small class="text-muted d-block">نوع</small>
                    <strong class="fs-5">${receiverType}</strong>
                </div>
            </div>
            <!-- ستون‌های خالی برای حفظ ساختار 4 ستونی در صورت نیاز -->
             <div class="col-md-6 mb-2"></div> 
        </div>
        ${receiverUrl !== '#' ? `
            <div class="mt-3 text-center">
                <a href="${receiverUrl}" target="_blank" class="btn btn-primary btn-sm">
                    مشاهده جزئیات رسیور در دیجی‌کالا
                </a>
            </div>
        ` : ''}
    `;

    // اضافه کردن بخش جدید به المنت هدف
    targetContainer.appendChild(receiverSection);
    console.log("اطلاعات رسیور با ساختار جدید نمایش داده شد.");
}



// --- توابع کمکی ---

// تابعی برای محاسبه تعداد رسیور (مشابه متد مدل شما)
function calculateReceiverCount(totalPixels, receiverCapacity) {
    if (!receiverCapacity || receiverCapacity <= 0) return { total_receivers: 0, spare_receivers: 1, total_with_spare: 1, receiver_capacity: 0 };

    const receiverCount = Math.ceil(totalPixels / receiverCapacity);
    const spareReceivers = 1; // همیشه یک عدد یدکی در نظر می‌گیریم
    const totalWithSpare = receiverCount + spareReceivers;

    return {
        total_receivers: receiverCount,
        spare_receivers: spareReceivers,
        total_with_spare: totalWithSpare,
        receiver_capacity: receiverCapacity
    };
}























/**
 * اعمال نسبت ابعاد
 */


function applyAspectRatio(widthRatio, heightRatio) {

    const pmBox = document.getElementById('pm');
    pmBox.innerHTML = ""; // پاک کردن پیام قبلی

    if (calcType === 'module') {
        const moduleCalcType = document.querySelector('input[name="moduleCalcType"]:checked').value;

        // ------------------------------
        // حالت 1: count (تعداد ماژول)
        // ------------------------------
        if (moduleCalcType === 'count' && selectedModule) {

            let horizontalCount = parseInt(document.getElementById('horizontalCount').value);
            if (isNaN(horizontalCount) || horizontalCount <= 0) horizontalCount = 1;

            // محاسبه تعداد ماژول عمودی برای حفظ نسبت تصویر کلی
            // (horizontalCount * moduleWidthCM) / (verticalCount * moduleHeightCM) = widthRatio / heightRatio
            // verticalCount = horizontalCount * moduleWidthCM * heightRatio / (moduleHeightCM * widthRatio)
            const moduleWidthCM = selectedModule.module_width / 10;
            const moduleHeightCM = selectedModule.module_height / 10;

            let verticalCount = Math.round(horizontalCount * moduleWidthCM * heightRatio / (moduleHeightCM * widthRatio));
            if (verticalCount < 1) verticalCount = 1;

            // محاسبه ابعاد کلی بر اساس تعداد ماژول‌های محاسبه شده
            const totalWidthCM = horizontalCount * moduleWidthCM;
            const totalHeightCM = verticalCount * moduleHeightCM;

            // نمایش تعداد ماژول‌ها در div با id="pm"
            pmBox.innerHTML = `
                <div class="row" style="margin-top:20px">
                    <div class="col-md-3 mb-2">
                        <div class="border p-2 rounded bg-white">
                            <small class="text-muted d-block">تعداد ماژول افقی</small>
                            <strong class="fs-5">${horizontalCount}</strong>
                        </div>
                    </div>
                    <div class="col-md-3 mb-2">
                        <div class="border p-2 rounded bg-white">
                            <small class="text-muted d-block">تعداد ماژول عمودی</small>
                            <strong class="fs-5">${verticalCount}</strong>
                        </div>
                    </div>
                </div>
                <div style="margin-top: 10px;">
                    ابعاد کلی محاسبه شده: ${totalWidthCM} × ${totalHeightCM} سانتی‌متر
                </div>
            `;
        }

        // ... (بقیه حالت‌ها مثل area و pixel در اینجا قرار می‌گیرد) ...

        // مثال برای حالت area: (برای کامل بودن اضافه شده، اگر لازم بود اصلاح کنید)
        else if (moduleCalcType === 'area' && selectedModule) {
            let lengthCM = parseFloat(document.getElementById('moduleLength').value);
            const moduleWidthCM = selectedModule.module_width / 10;
            const moduleHeightCM = selectedModule.module_height / 10;
            let heightCM = lengthCM * heightRatio / widthRatio;
            let moduleCountX = Math.ceil(lengthCM / moduleWidthCM);
            let finalLengthCM = moduleCountX * moduleWidthCM;
            let moduleCountY = Math.ceil(heightCM / moduleHeightCM);
            let finalHeightCM = moduleCountY * moduleHeightCM;

            pmBox.innerHTML = `
                <div class="row" style="margin-top:20px">
                    <div class="col-md-3 mb-2">
                        <div class="border p-2 rounded bg-white">
                            <small class="text-muted d-block">طول پیشنهادی</small>
                            <strong class="fs-5">${finalLengthCM}</strong>
                        </div>
                    </div>
                    <div class="col-md-3 mb-2">
                        <div class="border p-2 rounded bg-white">
                            <small class="text-muted d-block">ارتفاع پیشنهادی</small>
                            <strong class="fs-5">${finalHeightCM}</strong>
                        </div>
                    </div>
                </div>
                <div style="margin-top: 10px;">
                    تعداد ماژول: ${moduleCountX} × ${moduleCountY}
                </div>
            `;
        }

        // مثال برای حالت pixel: (برای کامل بودن اضافه شده، اگر لازم بود اصلاح کنید)
        else if (moduleCalcType === 'pixel' && selectedModule) {
            let pixelLength = parseInt(document.getElementById('pixelLength').value);
            const modulePixelsX = parseInt(selectedModule.pixels_x);
            const modulePixelsY = parseInt(selectedModule.pixels_y);
            let newPixelHeight = Math.round(pixelLength * heightRatio / widthRatio);
            const moduleCount = Math.ceil(newPixelHeight / modulePixelsY);
            let finalPixelHeight = moduleCount * modulePixelsY;

            pmBox.innerHTML = `
                <div class="row" style="margin-top:20px">
                    <div class="col-md-3 mb-2">
                        <div class="border p-2 rounded bg-white">
                            <small class="text-muted d-block">طول (پیکسل)</small>
                            <strong class="fs-5">${pixelLength}</strong>
                        </div>
                    </div>
                    <div class="col-md-3 mb-2">
                        <div class="border p-2 rounded bg-white">
                            <small class="text-muted d-block">ارتفاع پیشنهادی (پیکسل)</small>
                            <strong class="fs-5">${finalPixelHeight}</strong>
                        </div>
                    </div>
                </div>
                 <div style="margin-top: 10px;">
                    تعداد ماژول ارتفاع: ${moduleCount}
                </div>
            `;
        }
    }

    // updateCalculations();
}




/**
 * به‌روزرسانی محاسبات
 */
function updateCalculations() {

    if (calcType === 'module') {
        updateModuleCalculations();
    } else {
        updateCabinetCalculations();
    }
}

/**
 * تابع کمکی برای فرمت قیمت
 */
function formatPrice(price) {
    return parseInt(price).toLocaleString('fa-IR');
}

// توابع placeholder برای مقادیر فرضی
function getCustomerIdFromSomewhere() { return 1; }
function getUserIdFromSomewhere() { return 1; }

// =====================================================
// رویدادهای DOM
// =====================================================
document.addEventListener('DOMContentLoaded', function () {
    // بارگذاری داده‌ها
    loadModulesFromApi();
    loadRatioFromApi();
    loadCabinetFromApi();
    loadProcessorsFromApi();
    loadPowerFromApi();
    loadReceiversFromApi();
    loadControllersBrandsFromApi();

    displayAspectRatios();

    // رویداد تغییر محیط
    document.querySelectorAll('input[name="environmentType"]').forEach(radio => {
        radio.addEventListener('change', function () {
            displayModules(this.value);
            currentEnv = this.value;
        });
    });

    // رویداد تغییر نوع محصول (ماژول/کابینت) در مرحله 1
    document.querySelectorAll('input[name="productType"]').forEach(radio => {
        radio.addEventListener('change', function () {
            const moduleSection = document.getElementById('modulePanel');
            const cabinetSection = document.getElementById('cabinetSelectionSection');



            console.log(moduleSection);
            if (this.value === 'module') {
                moduleSection.style.display = 'flex';
                cabinetSection.style.display = 'none';
                calcType = 'module';
                displayModules(currentEnv);
            } else {
                moduleSection.style.display = 'none';
                cabinetSection.style.display = 'block';
                calcType = 'cabinet';
                displayCabinets();
            }

            updateCabinetCalculations();
        });
    });

    // رویداد تغییر نوع محاسبه (ماژول/کابینت)
    document.querySelectorAll('input[name="calculationType"]').forEach(radio => {
        radio.addEventListener('change', function () {
            if (this.value === 'module') {
                document.getElementById('moduleBasedSection').style.display = 'block';
                document.getElementById('cabinetBasedSection').style.display = 'none';
            } else {
                document.getElementById('moduleBasedSection').style.display = 'none';
                document.getElementById('cabinetBasedSection').style.display = 'block';
            }
            updateCalculations();
        });
    });

    // رویداد تغییر نوع محاسبه ماژول
    document.querySelectorAll('input[name="moduleCalcType"]').forEach(radio => {
        radio.addEventListener('change', function () {
            document.getElementById('areaInputs').style.display = 'none';
            document.getElementById('pixelInputs').style.display = 'none';
            document.getElementById('countInputs').style.display = 'none';

            if (this.value === 'area') {
                document.getElementById('areaInputs').style.display = 'flex';
            } else if (this.value === 'pixel') {
                document.getElementById('pixelInputs').style.display = 'flex';
            } else {
                document.getElementById('countInputs').style.display = 'flex';
            }

            updateCalculations();
        });
    });

    // رویداد تغییر نوع محاسبه کابینت
    document.querySelectorAll('input[name="cabinetCalcType"]').forEach(radio => {
        radio.addEventListener('change', function () {
            document.getElementById('cabinetAreaInputs').style.display = 'none';
            document.getElementById('cabinetPixelInputs').style.display = 'none';
            document.getElementById('cabinetCountInputs').style.display = 'none';

            if (this.value === 'area') {
                document.getElementById('cabinetAreaInputs').style.display = 'flex';
            } else if (this.value === 'pixel') {
                document.getElementById('cabinetPixelInputs').style.display = 'flex';
            } else {
                document.getElementById('cabinetCountInputs').style.display = 'flex';
            }

            updateCalculations();
        });
    });

    // رویدادهای تغییر ورودی‌ها
    const inputIds = [
        'moduleLength', 'moduleWidth', 'pixelLength', 'pixelWidth',
        'horizontalCount', 'verticalCount', 'cabinetLength', 'cabinetScreenWidth',
        'cabinetPixelLength', 'cabinetPixelWidth', 'cabinetHorizontalCount', 'cabinetVerticalCount'
    ];

    // inputIds.forEach(id => {
    //     const element = document.getElementById(id);
    //     if (element) {
    //         element.addEventListener('input', function () {
    //             // تاخیر برای جلوگیری از محاسبه مکرر
    //             clearTimeout(window.inputTimer);
    //             window.inputTimer = setTimeout(updateCalculations, 300);
    //         });
    //     }
    // });

    // دکمه‌های ناوبری
    const navigationButtons = [
        ['goToStep2', 'step2-tab', () => {
            const productType = document.querySelector('input[name="productType"]:checked').value;
            if (productType === 'module' && !selectedModule) {
                alert('لطفاً یک ماژول انتخاب کنید');
                return false;
            } else if (productType === 'cabinet' && !selectedCabinet) {
                alert('لطفاً یک کابینت انتخاب کنید');
                return false;
            }
            return true;
        }],
        ['backToStep1', 'step1-tab'],
        ['goToStep4', 'step4-tab'],
        ['backToStep2', 'step2-tab'],
        ['goToStep3', 'step3-tab', () => {
            if (!selectedController) {
                alert('لطفاً یک کنترلر انتخاب کنید');
                return false;
            }

            return true;
        }],
        ['goToStep5', 'step5-tab'],
        ['backToStep3', 'step3-tab'],

    ];

    navigationButtons.forEach(([btnId, tabId, validator]) => {
        const btn = document.getElementById(btnId);
        if (btn) {
            btn.addEventListener('click', function () {
                if (validator && !validator()) return;
                const tab = document.getElementById(tabId);
                if (tab) {
                    // فعال کردن تب
                    const tabInstance = new bootstrap.Tab(tab);
                    tabInstance.show();
                }
                // if (btnId === 'goToStep4') {
                //     setTimeout(updateFinalStep, 100);
                // }
            });
        }
    });

    // محاسبه اولیه
    // setTimeout(updateCalculations, 500);
});




document.querySelectorAll('.unit-price-input').forEach(input => {
    input.addEventListener('blur', function () {
        console.log("sdsd");
    });
});



$(document).ready(function () {


    $("input.form-control.form-control-sm.unit-price-input").on('input', function (calculationResults) {
        var currentValue = $(this).val();
        var parentTrId = $(this).closest('tr').attr('id');
        var typeId = parentTrId.replace('-row', '');

        console.log(typeId);
        return;


        // مطمئن شوید که والد tr وجود دارد و آیدی مشخصی دارد
        if (parentTrId) {
            console.log("Value: " + currentValue + ", Type ID: " + parentTrId);

            var id = 0;

            if (typeId = "module") {
                id = calculationResults.module.id;
            }

            if (typeId = "power") {
                id = powerData[0].id;
            }

            if (typeId = "processor") {
                id = calculationResults.processor.selectedProcessor.id;
            }

            if (typeId = "controller") {
                id = calculationResults.cards.selectedReceiver.id;
            }

            $.ajax({
                url: '/api/update-price',
                type: 'POST',
                contentType: 'application/json',
                data: JSON.stringify({
                    type_id: calculationResults.module.id,
                    price: currentValue
                }),
                success: function (response) {
                    // کاری که بعد از موفقیت آمیز بودن درخواست انجام می‌شود
                    console.log("Price updated successfully!");
                },
                error: function (xhr, status, error) {
                    // کاری که در صورت بروز خطا انجام می‌شود
                    console.error("Error updating price: " + error);
                }
            });
        } else {
            console.log("Parent TR ID not found.");
        }
    });
})