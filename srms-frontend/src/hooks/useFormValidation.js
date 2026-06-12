import { useState, useCallback } from 'react';

/**
 * Custom hook for form validation with real-time feedback
 */
export const useFormValidation = (initialValues = {}, onSubmit = null) => {
  const [values, setValues] = useState(initialValues);
  const [errors, setErrors] = useState({});
  const [touched, setTouched] = useState({});
  const [isSubmitting, setIsSubmitting] = useState(false);

  // Validation rules
  const validationRules = {
    email: (value) => {
      if (!value) return 'Email is required.';
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
        return 'Please enter a valid email address.';
      }
      return '';
    },
    password: (value) => {
      if (!value) return 'Password is required.';
      if (value.length < 8) return 'Password must be at least 8 characters.';
      if (!/[A-Z]/.test(value)) return 'Password must contain at least one uppercase letter.';
      if (!/[a-z]/.test(value)) return 'Password must contain at least one lowercase letter.';
      if (!/[0-9]/.test(value)) return 'Password must contain at least one number.';
      return '';
    },
    phone: (value) => {
      if (!value) return 'Phone number is required.';
      if (!/^[0-9\-\+\s\(\)]{10,}$/.test(value)) return 'Please enter a valid phone number.';
      return '';
    },
    name: (value) => {
      if (!value) return 'Name is required.';
      if (value.length < 2) return 'Name must be at least 2 characters.';
      if (!/^[a-zA-Z\s]+$/.test(value)) return 'Name can only contain letters and spaces.';
      return '';
    },
    required: (value) => {
      if (!value || (typeof value === 'string' && !value.trim())) {
        return 'This field is required.';
      }
      return '';
    },
  };

  // Validate single field
  const validateField = useCallback((name, value) => {
    const rule = validationRules[name];
    if (rule) {
      return rule(value);
    }
    return '';
  }, []);

  // Handle field change
  const handleChange = useCallback((e) => {
    const { name, value, type, checked } = e.target;
    const fieldValue = type === 'checkbox' ? checked : value;

    setValues((prev) => ({
      ...prev,
      [name]: fieldValue,
    }));

    // Real-time validation
    if (touched[name]) {
      const error = validateField(name, fieldValue);
      setErrors((prev) => ({
        ...prev,
        [name]: error,
      }));
    }
  }, [touched, validateField]);

  // Handle field blur
  const handleBlur = useCallback((e) => {
    const { name, value } = e.target;

    setTouched((prev) => ({
      ...prev,
      [name]: true,
    }));

    const error = validateField(name, value);
    setErrors((prev) => ({
      ...prev,
      [name]: error,
    }));
  }, [validateField]);

  // Handle form submit
  const handleSubmit = useCallback(
    async (e) => {
      e?.preventDefault();

      // Mark all fields as touched
      const newTouched = Object.keys(values).reduce((acc, key) => {
        acc[key] = true;
        return acc;
      }, {});
      setTouched(newTouched);

      // Validate all fields
      const newErrors = Object.keys(values).reduce((acc, key) => {
        const error = validateField(key, values[key]);
        if (error) acc[key] = error;
        return acc;
      }, {});

      setErrors(newErrors);

      // If there are no errors and onSubmit callback exists
      if (Object.keys(newErrors).length === 0 && onSubmit) {
        setIsSubmitting(true);
        try {
          await onSubmit(values);
        } catch (error) {
          console.error('Form submission error:', error);
        } finally {
          setIsSubmitting(false);
        }
      }
    },
    [values, validateField, onSubmit]
  );

  // Reset form
  const resetForm = useCallback(() => {
    setValues(initialValues);
    setErrors({});
    setTouched({});
    setIsSubmitting(false);
  }, [initialValues]);

  // Set field value
  const setFieldValue = useCallback((name, value) => {
    setValues((prev) => ({
      ...prev,
      [name]: value,
    }));
  }, []);

  return {
    values,
    errors,
    touched,
    isSubmitting,
    handleChange,
    handleBlur,
    handleSubmit,
    resetForm,
    setFieldValue,
    setFieldError: (name, error) => setErrors((prev) => ({ ...prev, [name]: error })),
  };
};
