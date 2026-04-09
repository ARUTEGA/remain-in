$(document).ready(function () {
    // Custom method for Katakana validation
    // $.validator.addMethod("katakana", function(value, element) {
    //     return this.optional(element) || /^[ァ-ンヴー]+$/.test(value);
    // }, "お名前（フリガナ）は全角カナで入力してください。");
    $.validator.addMethod("katakana", function(value, element) {
        regex = /[\u3000-\u303f\u3040-\u309f\u30a0-\u30ff\uff00-\uff9f\u4e00-\u9faf\u3400-\u4dbf]/;
        return this.optional(element) || regex.test(value);
    }, "お名前（フリガナ）は全角カナで入力してください。");

// Initialize validation
    $("#form-contact").validate({
        rules: {
            inquiry: {
                required: true
            },
            last_name: {
                required: true,
                minlength: 1,
                maxlength: 64
            },
            first_name: {
                required: true,
                minlength: 1,
                maxlength: 64
            },
            company: {
                required: true,
                minlength: 1,
                maxlength: 64
            },
            department: {
                minlength: 1,
                maxlength: 64
            },
            position: {
                minlength: 1,
                maxlength: 64
            },
            phone: {
                required: true,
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
            note: {
                required: true,
                maxlength: 400
            },
            checkForm: {
                required: true
            }
        },
        messages: {
            inquiry: {
                required: "お問い合わせ項目は必須です。"
            },
            last_name: {
                required: "お名前（姓）は必須です。",
                maxlength: "お名前は64文字以内で入力してください。"
            },
            first_name: {
                required: "お名前（名）は必須です。",
                maxlength: "お名前は64文字以内で入力してください。"
            },
            company: {
                required: "企業名は必須です。",
                maxlength: "企業名は64文字以内で入力してください。"
            },
            department: {
                maxlength: "部署名は64文字以内で入力してください。"
            },
            position: {
                maxlength: "役職は64文字以内で入力してください。"
            },
            phone: {
                required: "電話番号は必須です。",
                minlength: "電話番号は7文字以上で入力してください。",
                maxlength: "電話番号は12文字以内で入力してください。"
            },
            email: {
                required: "メールアドレスを入力してください。",
                email: "メールアドレスの形式が間違っています。",
                maxlength: "メールアドレスは255文字以内で入力してください。"
            },
            email_confirm: {
                required: "メールアドレス（確認）は必須です。",
                email: "メールアドレス（確認）の形式が間違っています。",
                equalTo: "メールアドレスが一致しません。",
                maxlength: "メールアドレス（確認）は255文字以内で入力してください。"
            },
            note: {
                required: "ご質問・お問い合わせ内容は必須です。",
                maxlength: "ご質問・お問い合わせ内容は400文字以内で入力してください。"
            },
            checkForm: {
                required: "プライバシーポリシーに同意してください。"
            },
            captcha: {
                required: "ロボットでないことを確認してください。"
            }
        },
        errorPlacement: function(error, element) {
            if (element.attr("type") === "checkbox") {
                error.insertAfter(element.closest(".form-check"));
            } else {
                error.insertAfter(element);
            }
        },
    });

    function startLoading() {
        $("#loading").removeClass("d-none");
        $("#blurLoading").removeClass("d-none");
    }

// Handle form submission with reCAPTCHA check
    $('.c-btn-action--form').click(function() {
        if ($('#form-contact').valid()) {
            var recaptchaResponse = $("#g-recaptcha-response").val();
            if (recaptchaResponse) {
                startLoading()
                $('#form-contact').submit();
                setTimeout(() => {
                    window.location.href = URL_CONTACT_THANK
                }, 3000)
            }
        }
    });

});

