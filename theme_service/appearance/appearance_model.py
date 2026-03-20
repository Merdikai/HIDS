from django.db import models


class Theme(models.Model):
    key = models.CharField(max_length=50, unique=True)
    name = models.CharField(max_length=100)
    is_active = models.BooleanField(default=True)

    def __str__(self):
        return self.name


class UserTheme(models.Model):
    ROLE_CHOICES = (
        ('admin', 'Admin'),
        ('doctor', 'Doctor'),
        ('medical', 'Medical'),
        ('user', 'User'),
    )

    user_id = models.IntegerField()
    role = models.CharField(max_length=20, choices=ROLE_CHOICES)
    theme = models.ForeignKey(Theme, on_delete=models.CASCADE)
    updated_at = models.DateTimeField(auto_now=True)

    class Meta:
        unique_together = ('user_id', 'role')

    def __str__(self):
        return f"{self.role}:{self.user_id} → {self.theme.key}"
