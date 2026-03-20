from rest_framework import serializers
from .appearance_model import Theme, UserTheme


class ThemeSerializer(serializers.ModelSerializer):
    class Meta:
        model = Theme
        fields = ['id', 'key', 'name']


class UserThemeSerializer(serializers.ModelSerializer):
    theme = ThemeSerializer(read_only=True)

    class Meta:
        model = UserTheme
        fields = ['user_id', 'role', 'theme']
