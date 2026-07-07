'use strict';

document.addEventListener("DOMContentLoaded", () => {
  const form = document.querySelector(".contact-form__form");

  if (!form) return;

  const fields = {
    company: {
      element: document.getElementById("company"),
      error: document.getElementById("company-error"),
      validate(value) {
        if (!value.trim()) {
          return "会社・屋号名を入力してください。";
        }

        return "";
      }
    },

    name: {
      element: document.getElementById("name"),
      error: document.getElementById("name-error"),
      validate(value) {
        if (!value.trim()) {
          return "お名前・ご担当者様を入力してください。";
        }

        return "";
      }
    },

    tel: {
      element: document.getElementById("tel"),
      error: document.getElementById("tel-error"),
      validate(value) {
        const normalizedValue = value
          .trim()
          .replace(/[０-９]/g, (character) =>
            String.fromCharCode(character.charCodeAt(0) - 65248)
          );

        if (!normalizedValue) {
          return "電話番号を入力してください。";
        }

        const phoneNumber = normalizedValue.replace(/[ー－\s()（）]/g, "-");
        const digitsOnly = phoneNumber.replace(/\D/g, "");

        if (!/^[0-9+\-]+$/.test(phoneNumber)) {
          return "電話番号は数字とハイフンで入力してください。";
        }

        if (digitsOnly.length < 10 || digitsOnly.length > 11) {
          return "電話番号を10〜11桁で入力してください。";
        }

        return "";
      }
    },

    email: {
      element: document.getElementById("email"),
      error: document.getElementById("email-error"),
      validate(value) {
        const email = value.trim();

        if (!email) {
          return "メールアドレスを入力してください。";
        }

        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (!emailPattern.test(email)) {
          return "正しいメールアドレスを入力してください。";
        }

        return "";
      }
    }
  };

  const showError = (field, message) => {
    field.element.classList.toggle("is-error", Boolean(message));
    field.element.setAttribute("aria-invalid", Boolean(message));

    field.error.textContent = message;
    field.error.classList.toggle("is-show", Boolean(message));
  };

  const validateField = (field) => {
    const message = field.validate(field.element.value);
    showError(field, message);

    return !message;
  };

  Object.values(fields).forEach((field) => {
    field.element.addEventListener("blur", () => {
      validateField(field);
    });

    field.element.addEventListener("input", () => {
      if (field.element.classList.contains("is-error")) {
        validateField(field);
      }
    });
  });

  form.addEventListener("submit", (event) => {
    let isValid = true;
    let firstInvalidField = null;

    Object.values(fields).forEach((field) => {
      const fieldIsValid = validateField(field);

      if (!fieldIsValid) {
        isValid = false;

        if (!firstInvalidField) {
          firstInvalidField = field.element;
        }
      }
    });

    if (!isValid) {
      event.preventDefault();
      firstInvalidField?.focus();
    }
  });
});