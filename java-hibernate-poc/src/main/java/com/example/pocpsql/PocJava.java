package com.example.pocpsql;

import jakarta.persistence.*;

@Entity
@Table(name = "poc_java")
public class PocJava {
    @Id
    @GeneratedValue(strategy = GenerationType.IDENTITY)
    private Integer id;

    @Column
    private String value;

    @Column(name = "encrypted_value")
    @Convert(converter = EncryptedValueConverter.class)
    private String encryptedValue;

    // Getters and setters
    public Integer getId() {
        return id;
    }

    public void setId(Integer id) {
        this.id = id;
    }

    public String getValue() {
        return value;
    }

    public void setValue(String value) {
        this.value = value;
    }

    public String getEncryptedValue() {
        return encryptedValue;
    }

    public void setEncryptedValue(String encryptedValue) {
        this.encryptedValue = encryptedValue;
    }
}