const passwordInput = document.getElementById("password");

const ruleLength = document.getElementById("rule-length");
const ruleLower  = document.getElementById("rule-lower");
const ruleUpper  = document.getElementById("rule-upper");
const ruleNumber = document.getElementById("rule-number");
const ruleSymbol = document.getElementById("rule-symbol");

// Regex simbol lengkap
const symbolRegex = /[!@#$%^&*()_\-+=\[\]{};:'"\\|,.<>\/?]/;

passwordInput.addEventListener("input", () => {
    const pwd = passwordInput.value;

    updateRule(ruleLength, pwd.length >= 8);
    updateRule(ruleLower, /[a-z]/.test(pwd));
    updateRule(ruleUpper, /[A-Z]/.test(pwd));
    updateRule(ruleNumber, /[0-9]/.test(pwd));
    updateRule(ruleSymbol, symbolRegex.test(pwd));
});

function updateRule(element, isValid) {
    if (isValid) {
        element.classList.add("valid");
    } else {
        element.classList.remove("valid");
    }
}
