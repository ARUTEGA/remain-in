$(document).ready(function () {
    // Custom method for Katakana validation
    // $.validator.addMethod("katakana", function(value, element) {
    //     return this.optional(element) || /^[ァ-ンヴー]+$/.test(value);
    // }, "お名前（フリガナ）は全角カナで入力してください。");
    $.validator.addMethod("katakana", function (value, element) {
        regex = /[\u3000-\u303f\u3040-\u309f\u30a0-\u30ff\uff00-\uff9f\u4e00-\u9faf\u3400-\u4dbf]/;
        return this.optional(element) || regex.test(value);
    }, "お名前（フリガナ）は全角カナで入力してください。");

    // $.validator.addMethod("alphabet", function (value, element) {
    //     return this.optional(element) || /^[a-zA-Z]+$/.test(value);
    // }, "お名前（アルファベット）は英字のみで入力してください。");

    // $.validator.addMethod("fullwidthAlphabet", function (value, element) {
    //     return this.optional(element) || /^[Ａ-Ｚａ-ｚぁ-んァ-ヶー一-龠々]+$/.test(value);
    // }, "お名前（全角文字）お名前は全角で入力してください。。");

    // Initialize validation
    $("#form-entry").validate({
        rules: {
            last_name: {
                required: true,
                minlength: 1,
                maxlength: 64,
                // fullwidthAlphabet: true
            },
            first_name: {
                required: true,
                minlength: 1,
                maxlength: 64,
                // fullwidthAlphabet: true
            },
            last_name_furigana: {
                required: true,
                katakana: true,
                minlength: 1,
                maxlength: 64
            },
            first_name_furigana: {
                required: true,
                katakana: true,
                minlength: 1,
                maxlength: 64
            },
            phone: {
                // digits: true,
                minlength: 7,
                maxlength: 12
            },
            email: {
                required: true,
                email: true,
                minlength: 1,
                maxlength: 255
            },
            email_confirm: {
                required: true,
                email: true,
                equalTo: "[name='email']",
            },
            job: {
                required: true,
                maxlength: 255
            },
            note: {
                maxlength: 400 // Set a reasonable limit for the note field
            },
            checkForm: {
                required: true
            }
        },
        messages: {
            last_name: {
                required: "お名前（姓）は必須です。",
                maxlength: "お名前は64文字以内で入力してください。"
            },
            first_name: {
                required: "お名前（名）は必須です。",
                maxlength: "お名前は64文字以内で入力してください。"
            },
            last_name_furigana: {
                required: "お名前（フリガナ）は64文字以内で入力してください。"
            },
            first_name_furigana: {
                required: "お名前（フリガナ）は64文字以内で入力してください。"
            },
            phone: {
                digits: "電話番号は数字のみで入力してください。",
                maxlength: "電話番号は12文字以内で入力してください。",
                minlength: "電話番号は7文字以上で入力してください。"
            },
            email: {
                required: "メールアドレスを入力してください。",
                email: "メールアドレスの形式が間違っています。",
                maxlength: "メールアドレスは100文字以内で入力してください。"
            },
            email_confirm: {
                required: "メールアドレスを入力してください。",
                email: "メールアドレスの形式が間違っています。",
                equalTo: "メールアドレスが一致しません。",
                maxlength: "メールアドレスは100文字以内で入力してください。"
            },
            job: {
                required: "現在のご職業を入力してください。",
                maxlength: "現在のご職業は400文字以内で入力してください。"
            },
            note: {
                maxlength: "その他自由記述は400文字以内で入力してください。"
            },
            checkForm: {
                required: "プライバシーポリシーに同意してください。"
            },
            captcha: {
                required: "プライバシーポリシーをご確認いただき、同意の上で送信してください。"
            }
        },
        errorPlacement: function (error, element) {
            if (element.attr("type") === "checkbox") {
                error.insertAfter(element.closest(".form-check"));
            } else {
                error.insertAfter(element.closest(".form-row"));
            }
        },
    });

    function startLoading() {
        $("#loading").removeClass("d-none");
        $("#blurLoading").removeClass("d-none");
    }
    $('#btn-submit').click(function () {
        if ($('#form-entry').valid()) {
            var recaptchaResponse = $("#g-recaptcha-response").val();
            if (recaptchaResponse) {
                startLoading()
                $('#form-entry').submit()
                setTimeout(() => {
                    window.location.href = URL_ENTRY_THANK
                }, 3000)
            }
        }
    })
});

